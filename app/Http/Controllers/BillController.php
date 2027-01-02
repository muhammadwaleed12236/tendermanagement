<?php

namespace App\Http\Controllers;

use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Company;
use App\Models\Department;
use App\Models\Tender;
use App\Models\User;
use App\Services\CompanyTemplateResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class BillController extends Controller
{
    public function index(Request $request)
    {
        return redirect()->route('bills.ready-to-print');
    }

    public function legacyIndex(Request $request)
    {
        $user = Auth::user();
        $baseQuery = Bill::query();

        // Vendors can only view their own bills
        if ($user && $user->isVendor()) {
            $baseQuery->where('vendor_id', $user->id);
        }

        if ($request->filled('department_id')) {
            $baseQuery->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $baseQuery->where(function ($q) use ($search) {
                $q->where('bill_number', 'like', "%{$search}%")
                  ->orWhere('milestone_description', 'like', "%{$search}%")
                  ->orWhereHas('vendor', function ($vq) use ($search) {
                      $vq->where('name', 'like', "%{$search}%")
                         ->orWhere('company_name', 'like', "%{$search}%");
                  });
            });
        }

        // Summary Card Stats (Preserves all 4 metrics without single-status filter collapse)
        $stats = [
            'total_amount' => (float) (clone $baseQuery)->sum(\Illuminate\Support\Facades\DB::raw('COALESCE(net_amount, gross_amount, 0)')),
            'total_count' => (clone $baseQuery)->count(),
            'generated_count' => (clone $baseQuery)->whereIn('status', ['approved', 'confirmed', 'generated'])->count(),
            'pending_count' => (clone $baseQuery)->whereIn('status', ['pending', 'draft', 'verified_by_dept'])->count(),
            'printed_count' => (clone $baseQuery)->whereIn('status', ['paid', 'printed'])->count(),
        ];

        // Apply status filter for paginated table list
        $query = (clone $baseQuery)->with(['tender', 'vendor', 'department', 'items', 'budgetHead', 'company']);

        if ($request->filled('status')) {
            $st = strtolower(trim($request->status));
            if ($st === 'draft' || $st === 'pending') {
                $query->whereIn('status', ['draft', 'pending', 'verified_by_dept']);
            } elseif ($st === 'confirmed' || $st === 'approved' || $st === 'generated') {
                $query->whereIn('status', ['confirmed', 'approved', 'generated']);
            } elseif ($st === 'paid' || $st === 'printed') {
                $query->whereIn('status', ['paid', 'printed']);
            } else {
                $query->where('status', $st);
            }
        }

        $bills = $query->latest()->paginate(10)->withQueryString();
        $departments = Department::where('status', 'active')->get();
        $companies = \App\Models\Company::selectable()->get();
        $billSlotCompanies = [];
        foreach ($bills as $b) {
            $billSlotCompanies[$b->id] = self::resolveSlotCompanies($b, $companies);
        }

        return view('bills.index', compact('bills', 'departments', 'stats', 'companies', 'billSlotCompanies'));
    }

    /**
     * Screen 1: Ready-to-Print Invoice & Bill Queue Dashboard
     */
    public function readyToPrint(Request $request)
    {
        $user = Auth::user();
        $companies = \App\Models\Company::selectable()
            ->orderByDesc('is_default')
            ->orderBy('company_name')
            ->get();

        $billQuery = Bill::with(['department', 'company', 'vendor', 'items', 'budgetHead'])
            ->whereNotIn('status', ['cancelled', 'rejected'])
            ->orderByDesc('invoice_date')
            ->orderByDesc('id');

        if ($user && $user->isVendor()) {
            $billQuery->where('vendor_id', $user->id);
        }

        $allQueueBills = $billQuery->get();
        $selectedCompanyId = $request->query('company_id', 'all');

        $companyCards = $companies->map(function ($co) use ($allQueueBills) {
            $coBills = $allQueueBills->where('company_id', $co->id)->values();
            $readyBills = $coBills->filter(fn ($b) => !in_array(strtolower((string) $b->status), ['printed', 'paid'], true))->values();
            $printedBills = $coBills->filter(fn ($b) => in_array(strtolower((string) $b->status), ['printed', 'paid'], true))->values();

            // Order: ready bills first (newest first), then printed bills (newest first)
            $displayBills = $readyBills->concat($printedBills)->values();

            return [
                'company' => $co,
                'bills' => $displayBills,
                'ready_count' => $readyBills->count(),
                'printed_count' => $printedBills->count(),
                'total_count' => $coBills->count(),
            ];
        })->filter(fn ($card) => $card['total_count'] > 0 || $card['company']->is_default)
          ->sort(function ($a, $b) {
              if ($a['ready_count'] !== $b['ready_count']) {
                  return $b['ready_count'] <=> $a['ready_count'];
              }
              if ($a['printed_count'] !== $b['printed_count']) {
                  return $b['printed_count'] <=> $a['printed_count'];
              }
              return strcmp((string) $a['company']->company_name, (string) $b['company']->company_name);
          })
          ->values();

        // Include any bills without a company under an Unassigned card if present
        $unassignedBills = $allQueueBills->whereNull('company_id')->values();
        $totalPrintReadyCount = $companyCards->sum('ready_count') + $unassignedBills->filter(fn ($b) => !in_array(strtolower((string) $b->status), ['printed', 'paid'], true))->count();

        return view('bills.ready_to_print', compact(
            'companyCards',
            'unassignedBills',
            'selectedCompanyId',
            'totalPrintReadyCount'
        ));
    }

    /**
     * Mark single bill as Printed or log Reprint with reason.
     */
    public function markPrinted(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $isAlreadyPrinted = in_array(strtolower((string) $bill->status), ['printed', 'paid'], true);
        if ($isAlreadyPrinted) {
            $request->validate([
                'reprint_reason' => 'required|string|min:3|max:255',
            ], [
                'reprint_reason.required' => 'Reprint reason is required for already printed invoices.',
            ]);
        }

        $oldStatus = $bill->status;
        if (!$isAlreadyPrinted) {
            $bill->update(['status' => 'printed']);
        }

        \App\Models\ActivityLog::record(
            action: $isAlreadyPrinted ? 'reprinted' : 'printed',
            module: 'Bills',
            description: ($isAlreadyPrinted ? 'Reprinted' : 'Printed') . " Bill #{$bill->bill_number}" . ($isAlreadyPrinted ? " (Reason: {$request->input('reprint_reason')})" : '') . '.',
            subject: $bill,
            properties: [
                'bill_number' => $bill->bill_number,
                'old_status' => $oldStatus,
                'new_status' => $bill->status,
                'doc_type' => $request->input('doc_type', 'invoice'),
                'copies' => (int) $request->input('copies', 1),
                'reprint_reason' => $request->input('reprint_reason'),
            ]
        );

        return response()->json([
            'success' => true,
            'status' => $bill->status,
            'is_duplicate' => $isAlreadyPrinted,
        ]);
    }

    /**
     * Save per-company Print Studio margins & dimensions.
     */
    public function saveStudioSettings(Request $request)
    {
        $validated = $request->validate([
            'company_id' => 'required|exists:companies,id',
            'header_height' => 'required|integer|min:0|max:360',
            'footer_height' => 'required|integer|min:0|max:260',
            'body_top_margin' => 'required|integer|min:0|max:360',
            'body_bottom_margin' => 'required|integer|min:0|max:280',
            'body_side_margin' => 'required|integer|min:0|max:120',
            'sig_top_margin' => 'nullable|integer|min:0|max:400',
            'sig_bottom_margin' => 'nullable|integer|min:0|max:180',
            'table_row_scale' => 'nullable|integer|min:60|max:800',
        ]);

        $company = \App\Models\Company::findOrFail($validated['company_id']);
        $updatePayload = [
            'header_height' => $validated['header_height'],
            'footer_height' => $validated['footer_height'],
            'body_top_margin' => $validated['body_top_margin'],
            'body_bottom_margin' => $validated['body_bottom_margin'],
            'body_side_margin' => $validated['body_side_margin'],
        ];
        if (array_key_exists('sig_top_margin', $validated) && $validated['sig_top_margin'] !== null) {
            $updatePayload['sig_top_margin'] = (int) $validated['sig_top_margin'];
        }
        if (array_key_exists('sig_bottom_margin', $validated) && $validated['sig_bottom_margin'] !== null) {
            $updatePayload['sig_bottom_margin'] = (int) $validated['sig_bottom_margin'];
        }
        if (array_key_exists('table_row_scale', $validated) && $validated['table_row_scale'] !== null) {
            $updatePayload['table_row_scale'] = (int) $validated['table_row_scale'];
        }
        $company->update($updatePayload);

        return response()->json(['success' => true, 'message' => 'Company print margins saved.']);
    }

    /**
     * Bulk Print Studio view (Company-wise expandable document & print controls + combined print sequence).
     */
    public function bulkPrint(Request $request)
    {
        $user = Auth::user();
        $orderedIds = collect(explode(',', (string) $request->query('ids', '')))
            ->map(fn ($id) => (int) trim($id))
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($orderedIds->isEmpty()) {
            return redirect()->route('bills.ready-to-print')->with('error', 'Please select at least one bill to bulk print.');
        }

        $query = Bill::with(['tender', 'vendor', 'company', 'department', 'creator', 'items'])
            ->whereIn('id', $orderedIds);
        if ($user && $user->isVendor()) {
            $query->where('vendor_id', $user->id);
        }

        $billsById = $query->get()->keyBy('id');
        $bills = $orderedIds->map(fn ($id) => $billsById->get($id))->filter()->values();

        if ($bills->isEmpty()) {
            return redirect()->route('bills.ready-to-print')->with('error', 'No accessible bills found for bulk printing.');
        }

        $defaultPrintMode = $request->query('print_mode') === 'letterhead' ? 'letterhead' : 'body_only';
        $defaultStamp = $request->boolean('stamp');

        $payload = $this->buildBulkPrintPayload($bills, [], $defaultPrintMode, $defaultStamp);

        return view('bills.bulk_print', array_merge($payload, [
            'billIdsCsv' => $bills->pluck('id')->implode(','),
            'defaultPrintMode' => $defaultPrintMode,
            'defaultStamp' => $defaultStamp,
        ]));
    }

    /**
     * Validate and re-render bulk print sheets server-side based on company-wise user selections.
     */
    public function bulkPrintRender(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'ids' => 'required|array|min:1',
            'ids.*' => 'integer|min:1',
            'selections' => 'nullable|array',
        ]);

        $orderedIds = collect($validated['ids'])->map(fn ($id) => (int) $id)->unique()->values();

        $query = Bill::with(['tender', 'vendor', 'company', 'department', 'creator', 'items'])
            ->whereIn('id', $orderedIds);
        if ($user && $user->isVendor()) {
            $query->where('vendor_id', $user->id);
        }

        $billsById = $query->get()->keyBy('id');
        $bills = $orderedIds->map(fn ($id) => $billsById->get($id))->filter()->values();

        if ($bills->isEmpty()) {
            return response()->json(['message' => 'No accessible bills selected.'], 422);
        }

        $selections = is_array($validated['selections'] ?? null) ? $validated['selections'] : [];
        $payload = $this->buildBulkPrintPayload($bills, $selections, 'body_only', false);

        return response()->json([
            'success' => true,
            'sheets' => $payload['orderedSheets'],
            'mark_printed_bills' => $payload['markPrintedBills'],
            'total_sheets' => count($payload['orderedSheets']),
        ]);
    }

    /**
     * Build company-grouped accordion config, pre-rendered sheet catalog, and strictly validated sheet sequence.
     */
    protected function buildBulkPrintPayload($bills, array $selections = [], string $defaultPrintMode = 'body_only', bool $defaultStamp = false): array
    {
        $resolver = app(CompanyTemplateResolver::class);
        $allCompanies = Company::selectable()->orderBy('id')->get();
        $fallbackCompany = $allCompanies->firstWhere('is_default', true) ?: $allCompanies->first();

        $companyGroupsMap = [];
        $billCatalog = [];
        $orderedSheets = [];
        $markPrintedBills = [];

        foreach ($bills as $bill) {
            $company = $bill->company ?: $fallbackCompany;
            if (!$company) {
                continue;
            }

            $compId = (int) $company->id;
            $compCfg = is_array($selections[(string) $compId] ?? ($selections[$compId] ?? null))
                ? ($selections[(string) $compId] ?? $selections[$compId])
                : [];

            $availableDocs = $resolver->availableDocumentsForBill($bill, $company);
            $validDocKeys = array_column($availableDocs, 'key');
            $stampMeta = $resolver->resolveStampForCompany($company);
            $hasStamp = !empty($stampMeta['available']);

            $compPrintMode = array_key_exists('print_mode', $compCfg)
                ? ($compCfg['print_mode'] === 'letterhead' ? 'letterhead' : 'body_only')
                : $defaultPrintMode;

            $compStamp = array_key_exists('stamp', $compCfg)
                ? ($hasStamp && filter_var($compCfg['stamp'], FILTER_VALIDATE_BOOLEAN))
                : ($hasStamp && $defaultStamp);

            $billsCfgMap = is_array($compCfg['bills'] ?? null) ? $compCfg['bills'] : [];
            $billCfg = is_array($billsCfgMap[(string) $bill->id] ?? ($billsCfgMap[$bill->id] ?? null))
                ? ($billsCfgMap[(string) $bill->id] ?? $billsCfgMap[$bill->id])
                : $compCfg;

            if (array_key_exists('docs', $billCfg) && is_array($billCfg['docs'])) {
                $requestedKeys = array_map('strval', $billCfg['docs']);
                $selectedDocKeys = array_values(array_intersect($validDocKeys, $requestedKeys));
            } else {
                $selectedDocKeys = $validDocKeys;
            }

            $includeQuotation = array_key_exists('include_quotation', $billCfg)
                ? filter_var($billCfg['include_quotation'], FILTER_VALIDATE_BOOLEAN)
                : true;

            $markupPercent = max(0.0, min(500.0, (float) ($billCfg['markup'] ?? 0)));
            $isAlreadyPrinted = in_array(strtolower((string) $bill->status), ['printed', 'paid'], true);
            $isAlMehran = $resolver->isAlMehranGasoline($company);

            $margins = [
                'top' => isset($compCfg['margins']['top']) ? max(0, min(360, (int) $compCfg['margins']['top'])) : (int) ($company->body_top_margin ?? 250),
                'bottom' => isset($compCfg['margins']['bottom']) ? max(0, min(280, (int) $compCfg['margins']['bottom'])) : (int) ($company->body_bottom_margin ?? 90),
                'side' => isset($compCfg['margins']['side']) ? max(0, min(120, (int) $compCfg['margins']['side'])) : (int) ($company->body_side_margin ?? 10),
            ];

            $spacing = [
                'sig_top' => isset($compCfg['spacing']['sig_top']) ? max(0, min(400, (int) $compCfg['spacing']['sig_top'])) : max(0, min(400, (int) ($company->sig_top_margin ?? 32))),
                'sig_bot' => isset($compCfg['spacing']['sig_bot']) ? max(0, min(180, (int) $compCfg['spacing']['sig_bot'])) : max(0, min(180, (int) ($company->sig_bottom_margin ?? 0))),
                'row_scale' => isset($compCfg['spacing']['row_scale']) ? max(60, min(800, (int) $compCfg['spacing']['row_scale'])) : max(60, min(800, (int) ($company->table_row_scale ?? 100))),
            ];

            if (!isset($companyGroupsMap[$compId])) {
                $companyGroupsMap[$compId] = [
                    'company' => $company,
                    'company_id' => $compId,
                    'company_name' => $company->company_name,
                    'vendor_no' => $company->vendor_no ?: ($company->vendor_ag_sindh ?: '—'),
                    'ntn' => $company->ntn ?: '—',
                    'has_stamp' => $hasStamp,
                    'default_print_mode' => $compPrintMode,
                    'default_stamp' => $compStamp,
                    'margins' => $margins,
                    'spacing' => $spacing,
                    'bills' => [],
                ];
            }

            $renderedDocs = [];
            foreach ($availableDocs as $docOpt) {
                $dKey = $docOpt['key'];
                $mType = $this->mapStudioDocType($dKey);
                $dCtx = $this->prepareDocumentContext($bill, $company, 0.0, $mType, null, null);
                $dHtml = view('bills.partials.preview_fragment', array_merge($dCtx, [
                    'bill' => $bill,
                    'company' => $company,
                    'allCompanies' => $allCompanies,
                    'printMode' => $compPrintMode,
                    'showStamp' => $compStamp,
                    'vendorNum' => 1,
                    'markupPercent' => 0.0,
                    'docType' => $mType,
                ]))->render();

                $renderedDocs[$dKey] = [
                    'key' => $dKey,
                    'label' => $docOpt['label'],
                    'orientation' => $docOpt['orientation'] ?? 'portrait',
                    'is_white_paper' => ($dKey === 'comparative_statement'),
                    'html' => $dHtml,
                ];
            }

            $qCtx = $this->prepareDocumentContext($bill, $company, $markupPercent, 'quotation', null, null);
            $qHtml = view('bills.partials.preview_fragment', array_merge($qCtx, [
                'bill' => $bill,
                'company' => $company,
                'allCompanies' => $allCompanies,
                'printMode' => $compPrintMode,
                'showStamp' => $compStamp,
                'vendorNum' => 1,
                'markupPercent' => $markupPercent,
                'docType' => 'quotation',
            ]))->render();

            $taxSummary = $resolver->resolveTaxConfiguration($bill);
            $billHead = strtoupper((string) ($bill->head_description_display ?: ($bill->head_of_account ?: 'Procurement')));
            $billAmount = (float) ($bill->net_amount ?: $bill->gross_amount);

            $billEntry = [
                'bill_id' => (int) $bill->id,
                'bill_number' => $bill->bill_number,
                'subject' => $billHead,
                'tax_label' => $taxSummary['label'] ?? 'Without Tax',
                'amount' => $billAmount,
                'is_printed' => $isAlreadyPrinted,
                'is_al_mehran' => $isAlMehran,
                'available_docs' => $availableDocs,
                'selected_docs' => $selectedDocKeys,
                'include_quotation' => $includeQuotation,
                'markup' => $markupPercent,
            ];

            $companyGroupsMap[$compId]['bills'][] = $billEntry;

            $billCatalog[$bill->id] = [
                'bill_id' => (int) $bill->id,
                'company_id' => $compId,
                'company_name' => $company->company_name,
                'bill_number' => $bill->bill_number,
                'is_printed' => $isAlreadyPrinted,
                'has_stamp' => $hasStamp,
                'margins' => $margins,
                'docs' => $renderedDocs,
                'quotation' => [
                    'key' => 'quotation',
                    'label' => 'Quotation',
                    'orientation' => $isAlMehran ? 'landscape' : 'portrait',
                    'is_white_paper' => false,
                    'html' => $qHtml,
                ],
            ];

            $printedKeysForBill = [];
            foreach ($selectedDocKeys as $sKey) {
                if (!isset($renderedDocs[$sKey])) {
                    continue;
                }
                $d = $renderedDocs[$sKey];
                $orderedSheets[] = [
                    'bill_id' => (int) $bill->id,
                    'company_id' => $compId,
                    'company_name' => $company->company_name,
                    'bill_number' => $bill->bill_number,
                    'doc_key' => $sKey,
                    'doc_label' => $d['label'],
                    'print_mode' => $compPrintMode,
                    'stamp' => $compStamp,
                    'orientation' => $d['orientation'],
                    'is_white_paper' => $d['is_white_paper'],
                    'margins' => $margins,
                    'spacing' => $spacing,
                    'is_printed' => $isAlreadyPrinted,
                    'html' => $d['html'],
                ];
                $printedKeysForBill[] = $sKey;
            }

            if ($includeQuotation) {
                $orderedSheets[] = [
                    'bill_id' => (int) $bill->id,
                    'company_id' => $compId,
                    'company_name' => $company->company_name,
                    'bill_number' => $bill->bill_number,
                    'doc_key' => 'quotation',
                    'doc_label' => 'Quotation',
                    'print_mode' => $compPrintMode,
                    'stamp' => $compStamp,
                    'orientation' => $isAlMehran ? 'landscape' : 'portrait',
                    'is_white_paper' => false,
                    'margins' => $margins,
                    'spacing' => $spacing,
                    'is_printed' => $isAlreadyPrinted,
                    'html' => $qHtml,
                ];
                $printedKeysForBill[] = 'quotation';
            }

            if (!empty($printedKeysForBill)) {
                $markPrintedBills[] = [
                    'bill_id' => (int) $bill->id,
                    'is_printed' => $isAlreadyPrinted,
                    'doc_types' => implode(',', $printedKeysForBill),
                ];
            }
        }

        $companyGroups = [];
        $cSeq = 1;
        foreach ($companyGroupsMap as $group) {
            $group['company_index'] = $cSeq++;
            $companyGroups[] = $group;
        }

        return compact('companyGroups', 'billCatalog', 'orderedSheets', 'markPrintedBills');
    }

    public function create(Request $request)
    {
        $user = Auth::user();
        $editId = (int) $request->query('edit', 0);
        $bill = null;

        if ($editId > 0) {
            if ($user && method_exists($user, 'hasAnyPermission') && !$user->hasAnyPermission(['bills.edit', 'bills.create'])) {
                abort(403, 'Unauthorized.');
            }
            $bill = Bill::with(['items', 'department', 'company', 'budgetHead', 'vendor'])->findOrFail($editId);
            if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
                abort(403, 'Unauthorized.');
            }
            $isPolEdit = !empty($bill->pol_table_type) || app(\App\Services\CompanyTemplateResolver::class)->isAlMehranGasoline($bill->company);
            if ($isPolEdit) {
                return redirect()->route('bills.create-pol', array_filter([
                    'edit' => $bill->id,
                    'return_to' => $request->query('return_to'),
                ]));
            }
        } else {
            if ($user && method_exists($user, 'hasAnyPermission') && !$user->hasAnyPermission(['bills.create'])) {
                abort(403, 'Unauthorized.');
            }
        }

        if ($user->isVendor()) {
            $vendors = collect([$user]);
        } else {
            $vendors = User::where('role', 'vendor')->get();
        }

        // Load departments with released budget info and their budget heads (+ quarterly slices)
        $departments = Department::where('status', 'active')->with(['releases', 'bills', 'budgetHeads.quarters'])->get();
        $tenders = Tender::with('department')->get();
        $selectedTenderId = $request->get('tender_id', $bill?->tender_id);
        $selectedDeptId = $request->get('department_id', $bill?->department_id);
        $linkedTender = ($selectedTenderId && !$bill) ? Tender::with('company')->find($selectedTenderId) : null;
        if ($linkedTender && !$selectedDeptId) {
            $selectedDeptId = $linkedTender->department_id;
        }

        // Load configured companies / suppliers (Name, Vendor No, NTN, GST, SST) and strictly scoped serial pools
        $companies = \App\Models\Company::selectable()->get();
        $defaultCompany = ($bill?->company)
            ?: ($linkedTender?->company ?: ($companies->firstWhere('is_default', true) ?: $companies->first()));
        $companySerialMap = $this->buildCompanySerialMap($companies);

        $defaultCompanyIdKey = (string) ($defaultCompany?->id ?? '');
        $nextFreeSerialNo = $defaultCompanyIdKey !== ''
            ? ($companySerialMap[$defaultCompanyIdKey]['next_bill_no'] ?? '')
            : '';

        $suggestedBillNumber = $bill?->bill_number ?: $nextFreeSerialNo;

        // Load all catalog products for instant datalist autocomplete & line item selection
        $products = \App\Models\Product::orderBy('description')->get(['id', 'description', 'head_of_account', 'head_description', 'unit', 'default_price']);

        return view('bills.create', compact('bill', 'departments', 'vendors', 'tenders', 'selectedTenderId', 'selectedDeptId', 'suggestedBillNumber', 'products', 'companies', 'defaultCompany', 'companySerialMap'));
    }

    public function createPol(Request $request)
    {
        $user = Auth::user();
        $editId = (int) $request->query('edit', 0);
        $bill = null;

        if ($editId > 0) {
            if ($user && method_exists($user, 'hasAnyPermission') && !$user->hasAnyPermission(['bills.edit', 'bills.create'])) {
                abort(403, 'Unauthorized.');
            }
            $bill = Bill::with(['items', 'department', 'company', 'budgetHead', 'vendor'])->findOrFail($editId);
            if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
                abort(403, 'Unauthorized.');
            }
        }

        $vendors = $user->isVendor() ? collect([$user]) : User::where('role', 'vendor')->get();
        $departments = Department::where('status', 'active')->with(['releases', 'bills', 'budgetHeads.quarters'])->get();
        $selectedDeptId = $request->get('department_id', $bill?->department_id);

        $companies = \App\Models\Company::selectable()->get();
        $resolver = app(\App\Services\CompanyTemplateResolver::class);
        $polCompany = $bill?->company
            ?: $companies->first(fn ($c) => $resolver->isAlMehranGasoline($c))
            ?: $companies->first(fn ($c) => str_contains(strtolower($c->company_name ?? ''), 'mehran'))
            ?: $companies->first();

        $companySerialMap = $this->buildCompanySerialMap($companies);
        $polCompanyIdKey = (string) ($polCompany?->id ?? '');
        $nextFreeSerialNo = $polCompanyIdKey !== ''
            ? ($companySerialMap[$polCompanyIdKey]['next_bill_no'] ?? '')
            : '';
        $suggestedBillNumber = $bill?->bill_number ?: $nextFreeSerialNo;

        return view('bills.create_pol', compact(
            'bill',
            'departments',
            'vendors',
            'selectedDeptId',
            'suggestedBillNumber',
            'companies',
            'polCompany',
            'companySerialMap'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'budget_head_id' => 'nullable|exists:department_budget_heads,id',
            'company_id' => 'nullable|exists:companies,id',
            'vendor_id' => 'nullable|exists:users,id',
            'tender_id' => 'nullable|exists:tenders,id',
            'bill_number' => 'nullable|string|max:50',
            'quarter' => 'nullable|string|max:50',
            'head_of_account' => 'nullable|string|max:2000',
            'head_code' => 'nullable|string|max:50',
            'head_description' => 'nullable|string|max:500',
            'cost_center' => 'nullable|string|max:50',
            'pol_table_type' => 'nullable|string|in:table_01,table_02,table_03',
            'pol_vehicle_type' => 'nullable|string|max:40',
            'pol_vehicle_no' => 'nullable|string|max:80',
            'pol_t12_acc_header' => 'nullable|string|max:40',
            'pol_t3_type_header' => 'nullable|string|max:40',
            'gst_rate' => 'nullable|numeric|min:0',
            'tax_type' => 'nullable|string|max:30',
            'gst_amount' => 'nullable|numeric|min:0',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'dispatch_date' => 'nullable|date',
            'remarks' => 'nullable|string|max:255',
            'milestone_description' => 'nullable|string',
            'tax_deduction' => 'nullable|numeric|min:0',
            'cheque_amount' => 'nullable|numeric|min:0',
            'agpr_vendor_no' => 'nullable|string|max:50',
            'vendor_type' => 'nullable|string|max:50',
            'vendor_number' => 'nullable|string|max:50',
            'strn_number' => 'nullable|string|max:50',
            'ntn_number' => 'nullable|string|max:50',
            'sst_number' => 'nullable|string|max:50',
            'attachment' => 'nullable|file|mimes:pdf,docx,zip,jpg,png|max:20480',
            'status' => 'nullable|string|in:pending,draft,approved,confirmed,paid',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:20000',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.quantity' => 'nullable|numeric|min:0',
            'items.*.qty_label' => 'nullable|string|max:60',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.fuel_amount' => 'nullable|numeric|min:0',
            'items.*.item_date' => 'nullable|date',
            'items.*.vehicle_type' => 'nullable|string|max:50',
            'items.*.vehicle_no' => 'nullable|string|max:80',
            'items.*.fuel_type' => 'nullable|string|max:30',
            'items.*.premier_rate' => 'nullable|numeric|min:0',
            'items.*.diesel_rate' => 'nullable|numeric|min:0',
            'items.*.cng_rate' => 'nullable|numeric|min:0',
            'items.*.oil_amount' => 'nullable|numeric|min:0',
            'items.*.brake_oil_amount' => 'nullable|numeric|min:0',
            'items.*.accessories_amount' => 'nullable|numeric|min:0',
            'items.*.lubricant_text' => 'nullable|string|max:500',
            'items.*.lubricant_type' => 'nullable|string|max:60',
        ], [
            'department_id.required' => 'Target Department select karna lazmi hai.',
            'items.required' => 'Kam az kam ek product item add karna lazmi hai.',
            'items.*.item_name.required' => 'Har line item ka naam / description lazmi hai.',
        ]);

        $department = Department::findOrFail($validated['department_id']);
        $vendorId = $validated['vendor_id'] ?? null;
        if (!$vendorId && $user->isVendor()) {
            $vendorId = $user->id;
        }
        $vendor = $vendorId ? User::find($vendorId) : null;

        // Vendors can only submit bills for themselves
        if ($user->isVendor() && $vendorId && $vendorId != $user->id) {
            abort(403, 'Unauthorized vendor submission.');
        }

        // Calculate gross total from all line items (including POL extras if provided)
        $gross = 0;
        $itemsData = [];
        foreach ($validated['items'] as $item) {
            $qty = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['unit_price'] ?? 0);
            $qtyLabel = !empty($item['qty_label']) ? trim((string) $item['qty_label']) : null;
            if ($qty <= 0 && $qtyLabel !== null && $price > 0) {
                $qty = 1.0;
            }
            $oilAmt = (float) round((float) ($item['oil_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $brakeAmt = (float) round((float) ($item['brake_oil_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $accAmt = (float) round((float) ($item['accessories_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $computedFuel = $qty * $price;
            $enteredFuel = isset($item['fuel_amount']) && $item['fuel_amount'] !== '' ? (float) $item['fuel_amount'] : null;
            $fuelAmt = ($enteredFuel !== null && $enteredFuel > 0 && $price > 0 && abs($enteredFuel - $computedFuel) <= max(5.0, $price * 0.015))
                ? (float) round($enteredFuel, 0, PHP_ROUND_HALF_UP)
                : (float) round($computedFuel, 0, PHP_ROUND_HALF_UP);
            $total = (float) round($fuelAmt + $oilAmt + $brakeAmt + $accAmt, 0, PHP_ROUND_HALF_UP);
            $gross += $total;

            $itemsData[] = [
                'item_name' => \App\Services\CompanyTemplateResolver::normalizeItemDescription($item['item_name']),
                'unit' => (isset($item['unit']) && trim($item['unit']) !== '') ? trim($item['unit']) : null,
                'quantity' => round($qty, 3),
                'qty_label' => $qtyLabel,
                'unit_price' => $price,
                'total_price' => $total,
                'item_date' => !empty($item['item_date']) ? $item['item_date'] : null,
                'vehicle_type' => !empty($item['vehicle_type']) ? trim($item['vehicle_type']) : null,
                'vehicle_no' => !empty($item['vehicle_no']) ? trim($item['vehicle_no']) : null,
                'fuel_type' => !empty($item['fuel_type']) ? trim($item['fuel_type']) : null,
                'premier_rate' => isset($item['premier_rate']) && $item['premier_rate'] !== '' ? (float) $item['premier_rate'] : null,
                'diesel_rate' => isset($item['diesel_rate']) && $item['diesel_rate'] !== '' ? (float) $item['diesel_rate'] : null,
                'cng_rate' => isset($item['cng_rate']) && $item['cng_rate'] !== '' ? (float) $item['cng_rate'] : null,
                'oil_amount' => $oilAmt,
                'brake_oil_amount' => $brakeAmt,
                'accessories_amount' => $accAmt,
                'lubricant_text' => !empty($item['lubricant_text']) ? trim((string) $item['lubricant_text']) : null,
                'lubricant_type' => !empty($item['lubricant_type']) ? trim((string) $item['lubricant_type']) : null,
            ];
        }

        if ($gross <= 0) {
            return back()->withInput()->with('error', 'Invoice must have at least one product with a valid price and quantity.');
        }

        if (empty($validated['pol_table_type'])) {
            $seenItemNames = [];
            foreach ($itemsData as $rowIdx => $iData) {
                $normName = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) ($iData['item_name'] ?? ''))));
                if ($normName === '') continue;
                if (isset($seenItemNames[$normName])) {
                    $dupMsg = 'Duplicate item description found on Row ' . $seenItemNames[$normName] . ' and Row ' . ($rowIdx + 1) . '. Please merge or differentiate duplicate rows before saving.';
                    return back()->withInput()->with('error', $dupMsg);
                }
                $seenItemNames[$normName] = $rowIdx + 1;
            }
        }

        $gross = (float) round($gross, 0, PHP_ROUND_HALF_UP);
        $selectedCompany = !empty($validated['company_id']) ? \App\Models\Company::find($validated['company_id']) : null;
        $isAlMehranPol = app(\App\Services\CompanyTemplateResolver::class)->isAlMehranGasoline($selectedCompany)
            || !empty($validated['pol_table_type']);

        if ($isAlMehranPol) {
            // Al-Mehran Gasoline: Strictly Fuel / POL simple bill without any tax or deduction
            $gstRate = 0.00;
            $gstAmount = 0.00;
            $taxType = 'without_tax';
            $taxDeduction = 0.00;
        } else {
            // GST / SST Calculation (Preserve user's Tax Mode even if Tax Rate is entered manually under Without Tax, half-up whole rupees)
            $inputRate = isset($validated['gst_rate']) && $validated['gst_rate'] !== '' ? (float) $validated['gst_rate'] : null;
            if ($request->filled('gst_amount') && (float) $request->gst_amount > 0) {
                $gstAmount = (float) round((float) $request->gst_amount, 0, PHP_ROUND_HALF_UP);
                $expectedRounded = $inputRate !== null ? (float) round(($gross * $inputRate) / 100, 0, PHP_ROUND_HALF_UP) : 0.0;
                if ($inputRate !== null && $inputRate > 0 && abs($gstAmount - $expectedRounded) <= 1.00) {
                    $gstRate = $inputRate;
                } else {
                    $gstRate = $gross > 0 ? round(($gstAmount / $gross) * 100, 2) : ($inputRate ?? 18.00);
                }
            } else {
                $gstRate = $inputRate ?? 18.00;
                $gstAmount = (float) round(($gross * $gstRate) / 100, 0, PHP_ROUND_HALF_UP);
            }
            $taxType = !empty($validated['tax_type'])
                ? $validated['tax_type']
                : ($gstRate <= 0 ? 'without_tax' : (abs($gstRate - 15.0) < 0.01 ? 'sst_15' : (abs($gstRate - 18.0) < 0.01 ? 'gst_18' : 'custom')));
            $taxDeduction = (float) round((float) ($validated['tax_deduction'] ?? 0), 0, PHP_ROUND_HALF_UP);
        }

        $totalPayable = (float) round(max(0, $gross + $gstAmount - $taxDeduction), 0, PHP_ROUND_HALF_UP);

        $billQuarter = !empty($validated['quarter'])
            ? $validated['quarter']
            : Bill::determineQuarter($validated['invoice_date']);
        $qNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($billQuarter);

        // 1. Account Head Budget Validation (Strict - prevents over-budget bill creation)
        $budgetHead = null;
        if (!empty($validated['budget_head_id'])) {
            $budgetHead = \App\Models\DepartmentBudgetHead::where('department_id', $department->id)
                ->with('quarters')
                ->find($validated['budget_head_id']);
        } elseif ($department->budgetHeads()->exists()) {
            $hc = trim((string) ($validated['head_code'] ?? ''));
            $hd = trim((string) ($validated['head_description'] ?? ''));
            $allDeptHeads = $department->budgetHeads()->with('quarters')->get();
            $isPolSubmission = !empty($validated['pol_table_type']) || $isAlMehranPol;
            $deptHeads = $isPolSubmission
                ? $allDeptHeads->filter(fn ($h) => $h->isPolHead())->values()
                : $allDeptHeads->reject(fn ($h) => $h->isPolHead())->values();

            if ($deptHeads->isNotEmpty()) {
                if ($hc !== '') {
                    $normHc = \App\Models\DepartmentBudgetHeadQuarter::normalizeHeadCode($hc);
                    $budgetHead = $deptHeads->first(fn ($h) => \App\Models\DepartmentBudgetHeadQuarter::normalizeHeadCode($h->head_code) === $normHc);
                }
                if (!$budgetHead && $hd !== '') {
                    $budgetHead = $deptHeads->first(fn ($h) => strcasecmp(trim((string) $h->head_name), $hd) === 0);
                }
                if (!$budgetHead) {
                    $errorMsg = $isPolSubmission
                        ? 'Please select a valid POL Account Head (CNG, POL Charges, or POL for Generator) with an active released budget before saving this bill.'
                        : 'Please select a valid Head / Product with an active released budget before saving this bill.';
                    return back()->withInput()->withErrors(['budget_head_id' => $errorMsg])->with('error', $errorMsg);
                }
            }
        }

        if ($budgetHead) {
            if ($qNum !== null && $budgetHead->quarters->isNotEmpty()) {
                $qRow = $budgetHead->quarters->firstWhere('quarter_number', $qNum);
                if (!$qRow) {
                    $headBalance = 0.0;
                } else {
                    $cumRelUpToQ = (float) $budgetHead->quarters->where('quarter_number', '<=', $qNum)->sum('released_budget');
                    $storedExpUpToQ = (float) $budgetHead->quarters->where('quarter_number', '<=', $qNum)->sum('expenditure');
                    $billsUpToQ = (float) \App\Models\Bill::where('budget_head_id', $budgetHead->id)
                        ->where('status', '!=', 'cancelled')
                        ->get(['quarter', 'invoice_date', 'net_amount'])
                        ->filter(function ($lb) use ($qNum) {
                            $bq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                                ?? ($lb->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($lb->invoice_date)) : null)
                                ?? 1;
                            return $bq <= $qNum;
                        })->sum('net_amount');
                    $spentUpToQ = max($storedExpUpToQ, $billsUpToQ);
                    $cumBalThroughQ = max(0.0, $cumRelUpToQ - $spentUpToQ);
                    $headBalance = min((float) $budgetHead->released_balance, $cumBalThroughQ);
                }
            } else {
                $headBalance = (float) $budgetHead->released_balance;
                if ($qNum !== null) {
                    $pq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($budgetHead->quarter);
                    if ($pq !== null && $pq !== $qNum) {
                        $headBalance = 0.0;
                    }
                }
            }
            if ($headBalance <= 0.009 || $totalPayable > ($headBalance + 0.009)) {
                $headLabel = $budgetHead->head_name ?: ($budgetHead->head_code ?: 'Selected Head');
                $errorMsg = "Account Head Budget Exceeded: Bill payable amount (PKR " . number_format($totalPayable, 2) . ") exceeds the available Released Budget Balance (PKR " . number_format($headBalance, 2) . ") for account head '{$headLabel}'.";
                return back()->withInput()->withErrors(['budget_head_id' => $errorMsg])->with('error', $errorMsg);
            }
        }

        // Compute Commission Snapshot & Account Head One-Bill Limit Non-Blocking Warning
        $chequeAmountInput = isset($validated['cheque_amount']) && $validated['cheque_amount'] !== '' ? (float) $validated['cheque_amount'] : null;
        $limitLookupHead = $budgetHead ?: (!empty($validated['head_code'])
            ? \App\Models\DepartmentBudgetHead::where('department_id', $department->id)->where('head_code', trim($validated['head_code']))->orderByDesc('id')->first()
            : null);
        $complianceSnapshot = $this->computeCommissionAndLimitSnapshot($department, $limitLookupHead, $totalPayable, $chequeAmountInput);

        // 2. Department Released Budget Ceiling Validation
        $availableReleasedBudget = $department->availableReleasedBudget();
        if ($availableReleasedBudget <= 0.009 || $totalPayable > ($availableReleasedBudget + 0.009)) {
            $errorMsg = "Account Head Budget Exceeded: Bill payable amount (PKR " . number_format($totalPayable, 2) . ") exceeds the available Released Budget Balance (PKR " . number_format($availableReleasedBudget, 2) . ") for department '{$department->name}'.";
            return back()->withInput()->withErrors(['department_id' => $errorMsg])->with('error', $errorMsg);
        }

        $docPath = null;
        if ($request->hasFile('attachment')) {
            $docPath = $request->file('attachment')->store('bills_invoices', 'public');
        }

        $milestoneDesc = !empty($validated['milestone_description'])
            ? trim($validated['milestone_description'])
            : 'Procurement of goods / store items as per bill';

        $companyId = $validated['company_id'] ?? null;
        $company = $companyId ? \App\Models\Company::find($companyId) : null;
        if (!$company) {
            $company = \App\Models\Company::where('is_default', true)->first();
            if ($company) {
                $companyId = $company->id;
            }
        }

        if (!$company) {
            return back()->withInput()
                ->withErrors(['company_id' => 'Please select a valid Company / Vendor before creating a bill.'])
                ->with('error', 'Please select a valid Company / Vendor before creating a bill.');
        }

        $companyFreeQuery = \App\Models\BillSerialNumber::where('company_id', $company->id)->free();
        if ((clone $companyFreeQuery)->count() <= 0) {
            $errMsg = "Cannot create bill: No available Bill & Serial Number exists for '{$company->company_name}'. Please add Bill & Serial Numbers for this company first in Master Data > Bill & Serial Number Management.";
            return back()->withInput()
                ->withErrors(['bill_number' => $errMsg])
                ->with('error', $errMsg);
        }

        // Strict company-wise Bill & Serial Number validation (no cross-company borrowing, no frozen reuse, no synthetic numbers)
        $requestedBillNo = trim($validated['bill_number'] ?? '');
        if ($requestedBillNo !== '') {
            if (\App\Models\BillSerialNumber::withTrashed()
                ->where('bill_no', $requestedBillNo)
                ->where(function ($q) {
                    $q->where('status', 'frozen')->orWhereNotNull('deleted_at');
                })->exists()) {
                return back()->withInput()
                    ->withErrors(['bill_number' => "Bill No. '{$requestedBillNo}' is permanently frozen/locked and cannot be reused."])
                    ->with('error', "Bill No. '{$requestedBillNo}' is permanently frozen and cannot be reused.");
            }

            if (\App\Models\BillSerialNumber::where('bill_no', $requestedBillNo)->where('company_id', '!=', $company->id)->exists()) {
                $errMsg = "Bill No. '{$requestedBillNo}' belongs to another company and cannot be used for '{$company->company_name}'.";
                return back()->withInput()
                    ->withErrors(['bill_number' => $errMsg])
                    ->with('error', $errMsg);
            }

            if (!(clone $companyFreeQuery)->where('bill_no', $requestedBillNo)->exists()) {
                $errMsg = "Bill No. '{$requestedBillNo}' is not stocked as an available number for '{$company->company_name}'. Please use an available Bill No. from this company's Bill & Serial Number pool.";
                return back()->withInput()
                    ->withErrors(['bill_number' => $errMsg])
                    ->with('error', $errMsg);
            }

            if (Bill::where('bill_number', $requestedBillNo)->exists()) {
                $errMsg = "Bill No. '{$requestedBillNo}' is already assigned to another bill.";
                return back()->withInput()
                    ->withErrors(['bill_number' => $errMsg])
                    ->with('error', $errMsg);
            }

            $billNumber = $requestedBillNo;
        } else {
            $nextFreeSerial = (clone $companyFreeQuery)->orderBy('id')->value('bill_no');
            if (!$nextFreeSerial || Bill::where('bill_number', $nextFreeSerial)->exists()) {
                $errMsg = "Cannot create bill: No unused Bill & Serial Number is available for '{$company->company_name}'. Please add Bill & Serial Numbers first.";
                return back()->withInput()
                    ->withErrors(['bill_number' => $errMsg])
                    ->with('error', $errMsg);
            }
            $billNumber = $nextFreeSerial;
        }

        $vendorType = !empty($validated['vendor_type']) ? trim($validated['vendor_type']) : 'AGPR';
        $companyDefaultVendorNo = $vendorType === 'AG Sindh'
            ? ($company?->vendor_ag_sindh ?: $company?->vendor_no)
            : ($company?->vendor_no ?: $company?->vendor_ag_sindh);
        $vendorNumber = !empty($validated['vendor_number'])
            ? trim($validated['vendor_number'])
            : (!empty($validated['agpr_vendor_no']) ? trim($validated['agpr_vendor_no']) : ($companyDefaultVendorNo ?? ($vendor?->agpr_vendor_no ?? '30368984')));
        $agprVendorNo = $vendorNumber;
        $strnNumber = !empty($validated['strn_number']) ? $validated['strn_number'] : ($company?->gst ?? ($vendor?->strn_number ?? '3277876289057'));
        $ntnNumber = !empty($validated['ntn_number']) ? $validated['ntn_number'] : ($company?->ntn ?? ($vendor?->tax_number ?? '3437101-0'));
        $sstNumber = !empty($validated['sst_number']) ? $validated['sst_number'] : ($company?->sst ?? 'S3437101-2');

        $headCode = !empty($validated['head_code']) ? trim($validated['head_code']) : ($budgetHead?->head_code ?: null);
        $headDesc = !empty($validated['head_description']) ? trim($validated['head_description']) : ($budgetHead?->head_name ?: null);
        $customSubj = trim((string) ($validated['head_of_account'] ?? ''));
        $headOfAccount = $customSubj !== ''
            ? $customSubj
            : ($headCode ? ($headCode . ($headDesc ? ' - ' . $headDesc : '')) : ($headDesc ?: 'Cost of Other Stores'));

        $resolvedBudgetHeadId = $budgetHead?->id ?? ($validated['budget_head_id'] ?? null);

        if (!empty($validated['pol_table_type'])) {
            $incomingItemSig = collect($itemsData)->map(function ($it) {
                return implode('|', [
                    (string) ($it['item_date'] ?? ''),
                    strtolower(trim((string) ($it['vehicle_no'] ?? ''))),
                    strtolower(trim((string) ($it['fuel_type'] ?? ''))),
                    round((float) ($it['quantity'] ?? 0), 3),
                    round((float) ($it['unit_price'] ?? 0), 2),
                    round((float) ($it['total_price'] ?? 0), 2),
                ]);
            })->sort()->implode('||');

            $candidatePolBills = Bill::with('items')
                ->where('department_id', $department->id)
                ->where('pol_table_type', $validated['pol_table_type'])
                ->whereDate('invoice_date', $validated['invoice_date'])
                ->where('net_amount', $totalPayable)
                ->where('status', '!=', 'cancelled')
                ->when($companyId, fn ($q) => $q->where('company_id', $companyId))
                ->when($resolvedBudgetHeadId, fn ($q) => $q->where('budget_head_id', $resolvedBudgetHeadId))
                ->get();

            foreach ($candidatePolBills as $existingPolBill) {
                $existingSig = $existingPolBill->items->map(function ($it) {
                    $d = $it->item_date ? (string) \Carbon\Carbon::parse($it->item_date)->toDateString() : '';
                    return implode('|', [
                        $d,
                        strtolower(trim((string) ($it->vehicle_no ?? ''))),
                        strtolower(trim((string) ($it->fuel_type ?? ''))),
                        round((float) ($it->quantity ?? 0), 3),
                        round((float) ($it->unit_price ?? 0), 2),
                        round((float) ($it->total_price ?? 0), 2),
                    ]);
                })->sort()->implode('||');

                if ($incomingItemSig !== '' && $incomingItemSig === $existingSig) {
                    $dupPolMsg = "Duplicate POL bill entry prevented: An identical POL bill (#{$existingPolBill->bill_number}) with the same account head, date, amount, and line items already exists.";
                    return back()->withInput()->with('error', $dupPolMsg);
                }
            }
        }

        $costCenter = !empty($validated['cost_center']) 
            ? trim($validated['cost_center']) 
            : ($department->code ?: 'KA-8914');

        $bill = Bill::create([
            'bill_number' => $billNumber,
            'quarter' => $billQuarter,
            'department_id' => $department->id,
            'department_name' => $department->name,
            'department_address' => $department->city ?: 'Karachi',
            'department_contact_no' => $department->contact_no,
            'budget_head_id' => $resolvedBudgetHeadId,
            'tender_id' => $validated['tender_id'] ?? null,
            'vendor_id' => $vendorId,
            'company_id' => $companyId,
            'head_of_account' => $headOfAccount,
            'head_code' => $headCode,
            'head_description' => $headDesc,
            'cost_center' => $costCenter,
            'pol_table_type' => $validated['pol_table_type'] ?? null,
            'pol_vehicle_type' => isset($validated['pol_vehicle_type']) ? trim((string) $validated['pol_vehicle_type']) : null,
            'pol_vehicle_no' => isset($validated['pol_vehicle_no']) && trim((string) $validated['pol_vehicle_no']) !== '' ? trim((string) $validated['pol_vehicle_no']) : null,
            'pol_col_header' => ($validated['pol_table_type'] ?? null) === 'table_03'
                ? (trim((string) ($validated['pol_t3_type_header'] ?? '')) ?: 'Type')
                : (($validated['pol_table_type'] ?? null) ? (trim((string) ($validated['pol_t12_acc_header'] ?? '')) ?: 'Accessories') : null),
            'gross_amount' => $gross,
            'gst_rate' => $gstRate,
            'tax_type' => $taxType,
            'gst_amount' => $gstAmount,
            'tax_deduction' => $taxDeduction,
            'net_amount' => $totalPayable,
            'cheque_amount' => $chequeAmountInput,
            'commission_applicable' => $complianceSnapshot['commission_applicable'],
            'commission_type' => $complianceSnapshot['commission_type'],
            'commission_basis' => $complianceSnapshot['commission_basis'],
            'commission_rate' => $complianceSnapshot['commission_rate'],
            'commission_amount' => $complianceSnapshot['commission_amount'],
            'commission_status' => $complianceSnapshot['commission_status'],
            'account_head_bill_limit' => $complianceSnapshot['account_head_bill_limit'],
            'bill_limit_exceeded' => $complianceSnapshot['bill_limit_exceeded'],
            'bill_limit_warning_message' => $complianceSnapshot['bill_limit_warning_message'],
            'agpr_vendor_no' => $agprVendorNo,
            'vendor_type' => $vendorType,
            'vendor_number' => $vendorNumber,
            'strn_number' => $strnNumber,
            'ntn_number' => $ntnNumber,
            'sst_number' => $sstNumber,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? null,
            'dispatch_date' => $validated['dispatch_date'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'milestone_description' => $milestoneDesc,
            'attachment_path' => $docPath,
            'status' => in_array($request->input('status'), ['approved', 'confirmed']) ? 'approved' : ($request->input('status') === 'draft' || $request->input('status') === 'pending' ? 'pending' : 'approved'),
            'created_by' => $user->id,
        ]);

        // Save multiple product line items
        foreach ($itemsData as $item) {
            $bill->items()->create($item);
        }

        // Permanently freeze matching company-scoped Bill & Serial Number record once bill is saved
        \App\Models\BillSerialNumber::free()
            ->where('company_id', $bill->company_id)
            ->where('bill_no', $bill->bill_number)
            ->update([
                'status' => 'frozen',
                'freeze_date' => now(),
                'used_in_bill' => $bill->bill_number,
                'remarks' => 'Auto Locked',
            ]);

        // Record expenditure on selected budget head if resolved or provided
        if ($resolvedBudgetHeadId) {
            $budgetHeadToAdjust = $budgetHead ?: \App\Models\DepartmentBudgetHead::find($resolvedBudgetHeadId);
            if ($budgetHeadToAdjust) {
                $this->adjustBudgetHeadExpenditure($budgetHeadToAdjust, $totalPayable, $billQuarter);
            }
        }

        if (!empty($bill->tender_id) && $bill->status === 'approved') {
            Tender::where('id', $bill->tender_id)
                ->where(function ($q) {
                    $q->whereNull('invoice_billing_status')->orWhere('invoice_billing_status', '!=', 'completed');
                })
                ->update(['invoice_billing_status' => 'generated']);
        }

        \App\Models\ActivityLog::record(
            action: 'created',
            module: 'Bills',
            description: "Generated Bill #{$bill->bill_number} for " . ($bill->department?->name ?? 'Department') . " (PKR " . number_format($bill->net_amount) . ") with " . count($itemsData) . " product items.",
            subject: $bill,
            properties: [
                'bill_number' => $bill->bill_number,
                'net_amount' => $bill->net_amount,
                'department' => $bill->department?->name,
                'company' => $bill->company?->company_name ?? ($bill->vendor?->company_name ?? 'Direct'),
                'items_count' => count($itemsData),
            ]
        );

        \App\Services\NotificationService::billCreated($bill);

        if ($complianceSnapshot['bill_limit_exceeded']) {
            \App\Models\ActivityLog::record(
                action: 'warning',
                module: 'Bills',
                description: "Bill Limit Warning on Bill #{$bill->bill_number}: {$complianceSnapshot['bill_limit_warning_message']}",
                subject: $bill
            );
        }

        if ($request->input('after_action') === 'print_studio' && $bill->status === 'approved') {
            $redir = redirect()->route('bills.invoice-design', $bill)->with('success', 'POL Bill #' . $billNumber . ' approved and ready for Print Preview Studio.');
        } else {
            $redir = redirect()->route('bills.ready-to-print')
                ->with('success', 'Bill / Invoice ' . $billNumber . ' created successfully with ' . count($itemsData) . ' product items!')
                ->with('popup_view_url', route('bills.invoice-design', $bill))
                ->with('popup_view_label', 'View Invoice');
        }

        if ($complianceSnapshot['bill_limit_exceeded']) {
            $redir->with('limit_warning', $complianceSnapshot['bill_limit_warning_message']);
        }

        return $redir;
    }

    public function show(Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items', 'budgetHead']);
        $companies = \App\Models\Company::selectable()->get();
        $slotCompanies = self::resolveSlotCompanies($bill, $companies);

        return view('bills.show', compact('bill', 'companies', 'slotCompanies'));
    }

    public function edit(Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $isPol = !empty($bill->pol_table_type) || app(\App\Services\CompanyTemplateResolver::class)->isAlMehranGasoline($bill->company);
        if ($isPol) {
            return redirect()->route('bills.create-pol', ['edit' => $bill->id]);
        }

        return redirect()->route('bills.create', ['edit' => $bill->id]);
    }

    public function update(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $validated = $request->validate([
            'department_id' => 'required|exists:departments,id',
            'budget_head_id' => 'nullable|exists:department_budget_heads,id',
            'company_id' => 'nullable|exists:companies,id',
            'vendor_id' => 'nullable|exists:users,id',
            'tender_id' => 'nullable|exists:tenders,id',
            'bill_number' => 'required|string|max:50',
            'quarter' => 'nullable|string|max:50',
            'head_of_account' => 'nullable|string|max:2000',
            'head_code' => 'nullable|string|max:50',
            'head_description' => 'nullable|string|max:500',
            'cost_center' => 'nullable|string|max:50',
            'pol_table_type' => 'nullable|string|in:table_01,table_02,table_03',
            'pol_vehicle_type' => 'nullable|string|max:40',
            'pol_vehicle_no' => 'nullable|string|max:80',
            'pol_t12_acc_header' => 'nullable|string|max:40',
            'pol_t3_type_header' => 'nullable|string|max:40',
            'gst_rate' => 'nullable|numeric|min:0',
            'tax_type' => 'nullable|string|max:30',
            'gst_amount' => 'nullable|numeric|min:0',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date',
            'dispatch_date' => 'nullable|date',
            'remarks' => 'nullable|string|max:255',
            'milestone_description' => 'nullable|string',
            'tax_deduction' => 'nullable|numeric|min:0',
            'cheque_amount' => 'nullable|numeric|min:0',
            'agpr_vendor_no' => 'nullable|string|max:50',
            'vendor_type' => 'nullable|string|max:50',
            'vendor_number' => 'nullable|string|max:50',
            'strn_number' => 'nullable|string|max:50',
            'ntn_number' => 'nullable|string|max:50',
            'sst_number' => 'nullable|string|max:50',
            'attachment' => 'nullable|file|mimes:pdf,docx,zip,jpg,png|max:20480',
            'status' => 'nullable|string|in:pending,draft,approved,confirmed,paid',
            'items' => 'required|array|min:1',
            'items.*.item_name' => 'required|string|max:20000',
            'items.*.unit' => 'nullable|string|max:50',
            'items.*.quantity' => 'nullable|numeric|min:0',
            'items.*.qty_label' => 'nullable|string|max:60',
            'items.*.unit_price' => 'nullable|numeric|min:0',
            'items.*.fuel_amount' => 'nullable|numeric|min:0',
            'items.*.item_date' => 'nullable|date',
            'items.*.vehicle_type' => 'nullable|string|max:50',
            'items.*.vehicle_no' => 'nullable|string|max:80',
            'items.*.fuel_type' => 'nullable|string|max:30',
            'items.*.premier_rate' => 'nullable|numeric|min:0',
            'items.*.diesel_rate' => 'nullable|numeric|min:0',
            'items.*.cng_rate' => 'nullable|numeric|min:0',
            'items.*.oil_amount' => 'nullable|numeric|min:0',
            'items.*.brake_oil_amount' => 'nullable|numeric|min:0',
            'items.*.accessories_amount' => 'nullable|numeric|min:0',
            'items.*.lubricant_text' => 'nullable|string|max:500',
            'items.*.lubricant_type' => 'nullable|string|max:60',
        ]);

        $department = Department::findOrFail($validated['department_id']);

        // Calculate gross total from line items (including POL extras if provided)
        $gross = 0;
        $itemsData = [];
        foreach ($validated['items'] as $item) {
            $qty = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['unit_price'] ?? 0);
            $qtyLabel = !empty($item['qty_label']) ? trim((string) $item['qty_label']) : null;
            if ($qty <= 0 && $qtyLabel !== null && $price > 0) {
                $qty = 1.0;
            }
            $oilAmt = (float) round((float) ($item['oil_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $brakeAmt = (float) round((float) ($item['brake_oil_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $accAmt = (float) round((float) ($item['accessories_amount'] ?? 0), 0, PHP_ROUND_HALF_UP);
            $computedFuel = $qty * $price;
            $enteredFuel = isset($item['fuel_amount']) && $item['fuel_amount'] !== '' ? (float) $item['fuel_amount'] : null;
            $fuelAmt = ($enteredFuel !== null && $enteredFuel > 0 && $price > 0 && abs($enteredFuel - $computedFuel) <= max(5.0, $price * 0.015))
                ? (float) round($enteredFuel, 0, PHP_ROUND_HALF_UP)
                : (float) round($computedFuel, 0, PHP_ROUND_HALF_UP);
            $total = (float) round($fuelAmt + $oilAmt + $brakeAmt + $accAmt, 0, PHP_ROUND_HALF_UP);
            $gross += $total;

            $itemsData[] = [
                'item_name' => \App\Services\CompanyTemplateResolver::normalizeItemDescription($item['item_name']),
                'unit' => (isset($item['unit']) && trim($item['unit']) !== '') ? trim($item['unit']) : null,
                'quantity' => round($qty, 3),
                'qty_label' => $qtyLabel,
                'unit_price' => $price,
                'total_price' => $total,
                'item_date' => !empty($item['item_date']) ? $item['item_date'] : null,
                'vehicle_type' => !empty($item['vehicle_type']) ? trim($item['vehicle_type']) : null,
                'vehicle_no' => !empty($item['vehicle_no']) ? trim($item['vehicle_no']) : null,
                'fuel_type' => !empty($item['fuel_type']) ? trim($item['fuel_type']) : null,
                'premier_rate' => isset($item['premier_rate']) && $item['premier_rate'] !== '' ? (float) $item['premier_rate'] : null,
                'diesel_rate' => isset($item['diesel_rate']) && $item['diesel_rate'] !== '' ? (float) $item['diesel_rate'] : null,
                'cng_rate' => isset($item['cng_rate']) && $item['cng_rate'] !== '' ? (float) $item['cng_rate'] : null,
                'oil_amount' => $oilAmt,
                'brake_oil_amount' => $brakeAmt,
                'accessories_amount' => $accAmt,
                'lubricant_text' => !empty($item['lubricant_text']) ? trim((string) $item['lubricant_text']) : null,
                'lubricant_type' => !empty($item['lubricant_type']) ? trim((string) $item['lubricant_type']) : null,
            ];
        }

        if ($gross <= 0) {
            return back()->withInput()->with('error', 'Invoice must have at least one product with a valid price and quantity.');
        }

        if (empty($validated['pol_table_type'])) {
            $seenItemNames = [];
            foreach ($itemsData as $rowIdx => $iData) {
                $normName = mb_strtolower(preg_replace('/\s+/', ' ', trim((string) ($iData['item_name'] ?? ''))));
                if ($normName === '') continue;
                if (isset($seenItemNames[$normName])) {
                    $dupMsg = 'Duplicate item description found on Row ' . $seenItemNames[$normName] . ' and Row ' . ($rowIdx + 1) . '. Please merge or differentiate duplicate rows before updating.';
                    return back()->withInput()->with('error', $dupMsg);
                }
                $seenItemNames[$normName] = $rowIdx + 1;
            }
        }

        $gross = (float) round($gross, 0, PHP_ROUND_HALF_UP);
        $selectedCompany = !empty($validated['company_id']) ? \App\Models\Company::find($validated['company_id']) : $bill->company;
        $isAlMehranPol = app(\App\Services\CompanyTemplateResolver::class)->isAlMehranGasoline($selectedCompany)
            || !empty($validated['pol_table_type'])
            || !empty($bill->pol_table_type);

        if ($isAlMehranPol) {
            $gstRate = 0.00;
            $gstAmount = 0.00;
            $taxType = 'without_tax';
            $taxDeduction = 0.00;
        } else {
            // GST / SST Calculation (Preserve user's Tax Mode even if Tax Rate is entered manually under Without Tax, half-up whole rupees)
            $inputRate = isset($validated['gst_rate']) && $validated['gst_rate'] !== '' ? (float) $validated['gst_rate'] : null;
            if ($request->filled('gst_amount') && (float) $request->gst_amount > 0) {
                $gstAmount = (float) round((float) $request->gst_amount, 0, PHP_ROUND_HALF_UP);
                $expectedRounded = $inputRate !== null ? (float) round(($gross * $inputRate) / 100, 0, PHP_ROUND_HALF_UP) : 0.0;
                if ($inputRate !== null && $inputRate > 0 && abs($gstAmount - $expectedRounded) <= 1.00) {
                    $gstRate = $inputRate;
                } else {
                    $gstRate = $gross > 0 ? round(($gstAmount / $gross) * 100, 2) : ($inputRate ?? 18.00);
                }
            } else {
                $gstRate = $inputRate ?? 0.00;
                $gstAmount = (float) round(($gross * $gstRate) / 100, 0, PHP_ROUND_HALF_UP);
            }
            $taxType = !empty($validated['tax_type'])
                ? $validated['tax_type']
                : ($gstRate <= 0 ? 'without_tax' : (abs($gstRate - 15.0) < 0.01 ? 'sst_15' : (abs($gstRate - 18.0) < 0.01 ? 'gst_18' : 'custom')));
            $taxDeduction = (float) round((float) ($validated['tax_deduction'] ?? 0), 0, PHP_ROUND_HALF_UP);
        }

        $totalPayable = (float) round(max(0, $gross + $gstAmount - $taxDeduction), 0, PHP_ROUND_HALF_UP);

        $department = Department::findOrFail($validated['department_id']);
        $oldHeadId = $bill->budget_head_id;
        $newHeadId = $validated['budget_head_id'] ?? null;
        $oldNetAmount = (float) $bill->net_amount;

        // 1. Account Head Budget Validation on Edit (without double-counting current bill)
        $newHead = null;
        $editQuarterStr = $validated['quarter'] ?? $bill->quarter;
        $editQNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($editQuarterStr);
        $oldQNum = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($bill->quarter);
        if ($newHeadId) {
            $newHead = \App\Models\DepartmentBudgetHead::where('department_id', $department->id)->with('quarters')->find($newHeadId);
            if ($newHead) {
                if ($oldHeadId == $newHeadId) {
                    // Previously saved bill was already added to expenditure, so calculate available balance excluding this bill
                    $effectiveAnnualBal = max(0, (float) $newHead->released_budget - max(0, (float) $newHead->expenditure - $oldNetAmount));
                    if ($editQNum !== null && $newHead->quarters->isNotEmpty()) {
                        $qRow = $newHead->quarters->firstWhere('quarter_number', $editQNum);
                        if (!$qRow) {
                            $effectiveHeadBalance = 0.0;
                        } else {
                            $cumRelUpToQ = (float) $newHead->quarters->where('quarter_number', '<=', $editQNum)->sum('released_budget');
                            $storedExpUpToQ = (float) $newHead->quarters->where('quarter_number', '<=', $editQNum)->sum('expenditure');
                            if ($oldQNum !== null && $oldQNum <= $editQNum) {
                                $storedExpUpToQ = max(0.0, $storedExpUpToQ - $oldNetAmount);
                            }
                            $billsUpToQ = (float) \App\Models\Bill::where('budget_head_id', $newHead->id)
                                ->where('id', '!=', $bill->id)
                                ->where('status', '!=', 'cancelled')
                                ->get(['quarter', 'invoice_date', 'net_amount'])
                                ->filter(function ($lb) use ($editQNum) {
                                    $bq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                                        ?? ($lb->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($lb->invoice_date)) : null)
                                        ?? 1;
                                    return $bq <= $editQNum;
                                })->sum('net_amount');
                            $spentUpToQ = max($storedExpUpToQ, $billsUpToQ);
                            $effectiveHeadBalance = min($effectiveAnnualBal, max(0.0, $cumRelUpToQ - $spentUpToQ));
                        }
                    } else {
                        $effectiveHeadBalance = $effectiveAnnualBal;
                        if ($editQNum !== null) {
                            $pq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($newHead->quarter);
                            if ($pq !== null && $pq !== $editQNum) {
                                $effectiveHeadBalance = 0.0;
                            }
                        }
                    }
                } else {
                    if ($editQNum !== null && $newHead->quarters->isNotEmpty()) {
                        $qRow = $newHead->quarters->firstWhere('quarter_number', $editQNum);
                        if (!$qRow) {
                            $effectiveHeadBalance = 0.0;
                        } else {
                            $cumRelUpToQ = (float) $newHead->quarters->where('quarter_number', '<=', $editQNum)->sum('released_budget');
                            $storedExpUpToQ = (float) $newHead->quarters->where('quarter_number', '<=', $editQNum)->sum('expenditure');
                            $billsUpToQ = (float) \App\Models\Bill::where('budget_head_id', $newHead->id)
                                ->where('status', '!=', 'cancelled')
                                ->get(['quarter', 'invoice_date', 'net_amount'])
                                ->filter(function ($lb) use ($editQNum) {
                                    $bq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                                        ?? ($lb->invoice_date ? \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber(\App\Models\Bill::determineQuarter($lb->invoice_date)) : null)
                                        ?? 1;
                                    return $bq <= $editQNum;
                                })->sum('net_amount');
                            $spentUpToQ = max($storedExpUpToQ, $billsUpToQ);
                            $effectiveHeadBalance = min((float) $newHead->released_balance, max(0.0, $cumRelUpToQ - $spentUpToQ));
                        }
                    } else {
                        $effectiveHeadBalance = (float) $newHead->released_balance;
                        if ($editQNum !== null) {
                            $pq = \App\Models\DepartmentBudgetHeadQuarter::normalizeQuarterNumber($newHead->quarter);
                            if ($pq !== null && $pq !== $editQNum) {
                                $effectiveHeadBalance = 0.0;
                            }
                        }
                    }
                }

                if ($totalPayable > ($effectiveHeadBalance + 0.009)) {
                    $headLabel = $newHead->head_name ?: ($newHead->head_code ?: 'Selected Head');
                    $errorMsg = "Account Head Budget Exceeded: Bill payable amount (PKR " . number_format($totalPayable, 2) . ") exceeds the available Released Budget Balance (PKR " . number_format($effectiveHeadBalance, 2) . ") for account head '{$headLabel}'.";
                    return back()->withInput()->withErrors(['budget_head_id' => $errorMsg])->with('error', $errorMsg);
                }
            }
        }

        $chequeAmountInput = $request->filled('cheque_amount') ? (float) $request->input('cheque_amount') : $bill->cheque_amount;
        $limitLookupHead = $newHead ?: ($bill->head_code
            ? \App\Models\DepartmentBudgetHead::where('department_id', $department->id)->where('head_code', trim((string) ($validated['head_code'] ?? $bill->head_code)))->orderByDesc('id')->first()
            : null);
        $complianceSnapshot = $this->computeCommissionAndLimitSnapshot($department, $limitLookupHead, $totalPayable, $chequeAmountInput);

        // 2. Department Released Budget Balance Validation on Edit (without double-counting current bill)
        $deptAvailable = $department->availableReleasedBudget();
        $wasDeductedFromDept = ($bill->department_id == $department->id) && (
            !empty($oldHeadId)
            || $bill->status === 'paid'
            || (!$department->budgetHeads()->exists() && $bill->status === 'approved')
        );
        $effectiveDeptAvailable = $wasDeductedFromDept
            ? ($deptAvailable + $oldNetAmount)
            : $deptAvailable;

        if ($effectiveDeptAvailable <= 0.009 || $totalPayable > ($effectiveDeptAvailable + 0.009)) {
            $errorMsg = "Account Head Budget Exceeded: Bill payable amount (PKR " . number_format($totalPayable, 2) . ") exceeds the available Released Budget Balance (PKR " . number_format($effectiveDeptAvailable, 2) . ") for department '{$department->name}'.";
            return back()->withInput()->withErrors(['department_id' => $errorMsg])->with('error', $errorMsg);
        }

        $oldQuarterStr = $bill->quarter;
        $targetQuarterStr = $validated['quarter'] ?? $bill->quarter;

        $docPath = $bill->attachment_path;
        if ($request->hasFile('attachment')) {
            $docPath = $request->file('attachment')->store('bills_invoices', 'public');
        }

        $companyId = $validated['company_id'] ?? $bill->company_id;
        $company = $companyId ? \App\Models\Company::find($companyId) : null;

        $vendorType = !empty($validated['vendor_type']) ? trim($validated['vendor_type']) : ($bill->vendor_type ?? 'AGPR');
        $companyDefaultVendorNo = $vendorType === 'AG Sindh'
            ? ($company?->vendor_ag_sindh ?: $company?->vendor_no)
            : ($company?->vendor_no ?: $company?->vendor_ag_sindh);
        $vendorNumber = !empty($validated['vendor_number'])
            ? trim($validated['vendor_number'])
            : (!empty($validated['agpr_vendor_no']) ? trim($validated['agpr_vendor_no']) : ($companyDefaultVendorNo ?? ($bill->vendor_number ?? $bill->agpr_vendor_no)));
        $agprVendorNo = $vendorNumber;
        $strnNumber = !empty($validated['strn_number']) ? $validated['strn_number'] : ($company?->gst ?? $bill->strn_number);
        $ntnNumber = !empty($validated['ntn_number']) ? $validated['ntn_number'] : ($company?->ntn ?? $bill->ntn_number);
        $sstNumber = !empty($validated['sst_number']) ? $validated['sst_number'] : ($company?->sst ?? $bill->sst_number);

        $headCode = !empty($validated['head_code']) ? trim($validated['head_code']) : null;
        $headDesc = !empty($validated['head_description']) ? trim($validated['head_description']) : null;
        $customSubj = trim((string) ($validated['head_of_account'] ?? ''));
        $headOfAccount = $customSubj !== ''
            ? $customSubj
            : ($headCode ? ($headCode . ($headDesc ? ' - ' . $headDesc : '')) : $bill->head_of_account);

        $billQuarter = !empty($validated['quarter']) 
            ? $validated['quarter'] 
            : ($bill->quarter ?: Bill::determineQuarter($validated['invoice_date']));

        $costCenter = !empty($validated['cost_center']) 
            ? trim($validated['cost_center']) 
            : ($department->code ?: 'KA-8914');

        $rawStatus = $request->input('status', $bill->status);
        $newStatus = in_array($rawStatus, ['approved', 'confirmed']) ? 'approved' : (in_array($rawStatus, ['draft', 'pending']) ? 'pending' : $rawStatus);

        $bill->update([
            'bill_number' => trim($validated['bill_number']),
            'quarter' => $billQuarter,
            'department_id' => $department->id,
            'department_name' => $department->name,
            'department_address' => $department->city ?: 'Karachi',
            'department_contact_no' => $department->contact_no,
            'budget_head_id' => $newHeadId,
            'tender_id' => $validated['tender_id'] ?? $bill->tender_id,
            'company_id' => $companyId,
            'head_of_account' => $headOfAccount,
            'head_code' => $headCode,
            'head_description' => $headDesc,
            'cost_center' => $costCenter,
            'pol_table_type' => $validated['pol_table_type'] ?? $bill->pol_table_type,
            'pol_vehicle_type' => isset($validated['pol_vehicle_type']) ? trim((string) $validated['pol_vehicle_type']) : $bill->pol_vehicle_type,
            'pol_vehicle_no' => array_key_exists('pol_vehicle_no', $validated) ? (trim((string) ($validated['pol_vehicle_no'] ?? '')) !== '' ? trim((string) $validated['pol_vehicle_no']) : null) : $bill->pol_vehicle_no,
            'pol_col_header' => ($validated['pol_table_type'] ?? $bill->pol_table_type) === 'table_03'
                ? (trim((string) ($validated['pol_t3_type_header'] ?? '')) ?: ($bill->pol_col_header ?: 'Type'))
                : (($validated['pol_table_type'] ?? $bill->pol_table_type) ? (trim((string) ($validated['pol_t12_acc_header'] ?? '')) ?: ($bill->pol_col_header ?: 'Accessories')) : $bill->pol_col_header),
            'gross_amount' => $gross,
            'gst_rate' => $gstRate,
            'tax_type' => $taxType,
            'gst_amount' => $gstAmount,
            'tax_deduction' => $taxDeduction,
            'net_amount' => $totalPayable,
            'cheque_amount' => $chequeAmountInput,
            'commission_applicable' => $complianceSnapshot['commission_applicable'],
            'commission_type' => $complianceSnapshot['commission_type'],
            'commission_basis' => $complianceSnapshot['commission_basis'],
            'commission_rate' => $complianceSnapshot['commission_rate'],
            'commission_amount' => $complianceSnapshot['commission_amount'],
            'commission_status' => $complianceSnapshot['commission_status'],
            'account_head_bill_limit' => $complianceSnapshot['account_head_bill_limit'],
            'bill_limit_exceeded' => $complianceSnapshot['bill_limit_exceeded'],
            'bill_limit_warning_message' => $complianceSnapshot['bill_limit_warning_message'],
            'agpr_vendor_no' => $agprVendorNo,
            'vendor_type' => $vendorType,
            'vendor_number' => $vendorNumber,
            'strn_number' => $strnNumber,
            'ntn_number' => $ntnNumber,
            'sst_number' => $sstNumber,
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? $bill->due_date,
            'dispatch_date' => $validated['dispatch_date'] ?? null,
            'remarks' => $validated['remarks'] ?? null,
            'milestone_description' => !empty($validated['milestone_description']) ? trim($validated['milestone_description']) : $bill->milestone_description,
            'attachment_path' => $docPath,
            'status' => $newStatus,
        ]);

        // Replace product items
        $bill->items()->delete();
        foreach ($itemsData as $item) {
            $bill->items()->create($item);
        }

        // Reconcile budget head expenditure AFTER bill update persists so quarterly totals see updated rows
        if ($oldHeadId && $oldHeadId != $newHeadId) {
            $oldHead = \App\Models\DepartmentBudgetHead::find($oldHeadId);
            if ($oldHead) {
                $this->adjustBudgetHeadExpenditure($oldHead, -$oldNetAmount, $oldQuarterStr);
            }
        }
        if ($newHeadId) {
            $newHead = \App\Models\DepartmentBudgetHead::find($newHeadId);
            if ($newHead) {
                if ($oldHeadId == $newHeadId) {
                    if ($targetQuarterStr && $oldQuarterStr && $targetQuarterStr !== $oldQuarterStr) {
                        $this->adjustBudgetHeadExpenditure($newHead, -$oldNetAmount, $oldQuarterStr);
                        $this->adjustBudgetHeadExpenditure($newHead, $totalPayable, $targetQuarterStr);
                    } else {
                        $diff = $totalPayable - $oldNetAmount;
                        if (abs($diff) > 0.0001) {
                            $this->adjustBudgetHeadExpenditure($newHead, $diff, $targetQuarterStr);
                        }
                    }
                } else {
                    $this->adjustBudgetHeadExpenditure($newHead, $totalPayable, $targetQuarterStr);
                }
            }
        } elseif ($oldHeadId) {
            $oldHead = \App\Models\DepartmentBudgetHead::find($oldHeadId);
            if ($oldHead) {
                $this->adjustBudgetHeadExpenditure($oldHead, -$oldNetAmount, $oldQuarterStr);
            }
        }

        \App\Models\ActivityLog::record(
            action: 'updated',
            module: 'Bills',
            description: "Updated Bill #{$bill->bill_number} for {$department->name} (Total: PKR " . number_format($bill->net_amount) . ").",
            subject: $bill,
            properties: [
                'bill_id' => $bill->id,
                'bill_number' => $bill->bill_number,
                'net_amount' => $bill->net_amount,
            ]
        );

        if ($request->input('return_to') === 'print_studio') {
            $redirectResp = redirect()->route('bills.invoice-design', $bill)->with('success', "Bill #{$bill->bill_number} updated successfully — ready to print!");
        } else {
            $redirectResp = redirect()->route('bills.ready-to-print')
                ->with('success', "Bill #{$bill->bill_number} has been updated successfully!")
                ->with('popup_view_url', route('bills.invoice-design', $bill))
                ->with('popup_view_label', 'View Invoice');
        }
        if ($complianceSnapshot['bill_limit_exceeded']) {
            \App\Models\ActivityLog::record(
                action: 'warning',
                module: 'Bills',
                description: "Bill Limit Warning on Bill #{$bill->bill_number}: {$complianceSnapshot['bill_limit_warning_message']}",
                subject: $bill
            );
            $redirectResp->with('limit_warning', $complianceSnapshot['bill_limit_warning_message']);
        }
        return $redirectResp;
    }

    /**
     * Snapshot department-wise commission and Account Head one-bill limit compliance on Bill save.
     */
    private function computeCommissionAndLimitSnapshot(
        Department $department,
        ?\App\Models\DepartmentBudgetHead $budgetHead,
        float $billAmount,
        ?float $chequeAmount = null
    ): array {
        $comm = $department->calculateCommission($billAmount, (float) ($chequeAmount ?? 0));

        $limit = $budgetHead && $budgetHead->max_one_bill_limit !== null && (float) $budgetHead->max_one_bill_limit > 0
            ? (float) $budgetHead->max_one_bill_limit
            : null;
        $exceeded = $limit !== null && $billAmount > $limit;
        $warnMsg = $exceeded
            ? 'BILL LIMIT EXCEEDED: The bill amount (Rs. ' . number_format($billAmount, 2) . ') is greater than the allowed one bill limit (Rs. ' . number_format($limit, 2) . ') for this account head.'
            : null;

        return [
            'commission_applicable' => $comm['applicable'],
            'commission_type' => $comm['type'],
            'commission_basis' => $comm['basis'],
            'commission_rate' => $comm['rate'] > 0 ? $comm['rate'] : null,
            'commission_amount' => $comm['applicable'] ? $comm['amount'] : null,
            'commission_status' => $comm['status'],
            'account_head_bill_limit' => $limit,
            'bill_limit_exceeded' => $exceeded,
            'bill_limit_warning_message' => $warnMsg,
        ];
    }

    protected function deleteSingleBill(Bill $bill): string
    {
        $oldHeadId = $bill->budget_head_id;
        $oldAmount = (float) $bill->net_amount;
        $oldQuarter = $bill->quarter;
        $billNo = (string) $bill->bill_number;

        $bill->items()->delete();
        $bill->delete();

        // Adjust budget head expenditure AFTER bill deletion so reconcileHeadTotals excludes this deleted bill
        if ($oldHeadId) {
            $head = \App\Models\DepartmentBudgetHead::find($oldHeadId);
            if ($head) {
                $this->adjustBudgetHeadExpenditure($head, -$oldAmount, $oldQuarter);
            }
        }

        return $billNo;
    }

    public function destroy(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $billNo = $this->deleteSingleBill($bill);

        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Bills',
            description: "Deleted Bill #{$billNo}.",
            properties: ['bill_number' => $billNo]
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "Bill #{$billNo} deleted successfully.");
        }

        return redirect()->route('bills.ready-to-print')->with('success', "Bill #{$billNo} deleted successfully.");
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'bill_ids' => 'required|array|min:1',
            'bill_ids.*' => 'integer',
        ]);

        $ids = array_values(array_unique(array_map('intval', $validated['bill_ids'])));
        $user = Auth::user();

        $query = Bill::whereIn('id', $ids);
        if ($user && $user->isVendor()) {
            $query->where('vendor_id', $user->id);
        }

        $bills = $query->get();
        if ($bills->isEmpty()) {
            return back()->with('error', 'No matching active records found to delete.');
        }

        $deletedNos = [];
        \Illuminate\Support\Facades\DB::transaction(function () use ($bills, &$deletedNos) {
            foreach ($bills as $bill) {
                $deletedNos[] = $this->deleteSingleBill($bill);
            }
        });

        $deletedCount = count($deletedNos);
        \App\Models\ActivityLog::record(
            action: 'deleted',
            module: 'Bills',
            description: "Bulk deleted {$deletedCount} bill(s): " . implode(', ', $deletedNos),
            properties: ['count' => $deletedCount, 'bill_numbers' => $deletedNos]
        );

        $redirectTo = trim((string) $request->input('redirect_to', ''));
        if ($redirectTo !== '' && str_starts_with($redirectTo, url('/'))) {
            return redirect($redirectTo)->with('success', "{$deletedCount} selected bill(s) deleted successfully.");
        }

        return redirect()->route('bills.daily-report')->with('success', "{$deletedCount} selected bill(s) deleted successfully.");
    }

    /**
     * Build strict per-company available Bill & Serial Number map.
     */
    protected function buildCompanySerialMap($companies): array
    {
        $map = [];
        foreach ($companies as $comp) {
            $freeQuery = \App\Models\BillSerialNumber::where('company_id', $comp->id)->free();
            $firstFree = (clone $freeQuery)->orderBy('id')->first();
            $map[(string) $comp->id] = [
                'company_name' => $comp->company_name,
                'free_count' => (int) (clone $freeQuery)->count(),
                'next_bill_no' => $firstFree?->bill_no ?? '',
                'next_serial_no' => $firstFree?->serial_no ?? '',
                'free_bill_nos' => (clone $freeQuery)->orderBy('id')->pluck('bill_no')->values()->all(),
            ];
        }
        return $map;
    }

    /**
     * Build unified bill/company/tax/template payload for invoice, quotation, and print views.
     */
    public function prepareDocumentContext(
        Bill $bill,
        ?Company $company,
        float $markupPercent = 0.0,
        string $documentType = 'invoice',
        ?string $overrideTaxMode = null,
        ?string $overrideGalleryTemplate = null
    ): array {
        $resolver = app(CompanyTemplateResolver::class);
        $resolution = $resolver->resolveForDocument(
            $company,
            $bill,
            $documentType,
            $overrideTaxMode,
            $overrideGalleryTemplate
        );

        $factor = 1 + ($markupPercent / 100);

        $isSameCompanyAsBill = !$company || !$bill->company_id || ((int) $company->id === (int) $bill->company_id);

        $vendorName = $company?->company_name ?: ($bill->vendor ? ($bill->vendor->company_name ?: $bill->vendor->name) : 'M/S. COMZON');
        $vendorAddress = $company?->address ?: 'Office # 1/2 Block # 6, PECHS Nursery Karachi';
        $vendorPhone = $company?->contact_number ?: ($bill->vendor?->phone ?: '-');
        $vendorEmail = $company?->email ?: 'info@company.com';

        $companyPreferredVendorNo = ($isSameCompanyAsBill && $bill->vendor_type === 'AG Sindh')
            ? ($company?->vendor_ag_sindh ?: $company?->vendor_no)
            : ($company?->vendor_no ?: $company?->vendor_ag_sindh);

        $vendorNtn = $isSameCompanyAsBill
            ? ($bill->ntn_number ?: ($company?->ntn ?: ($bill->vendor?->tax_number ?: '3437101-0')))
            : ($company?->ntn ?: '3437101-0');
        $vendorStrn = $isSameCompanyAsBill
            ? ($bill->strn_number ?: ($company?->gst ?: ($bill->vendor?->strn_number ?: '3277876289057')))
            : ($company?->gst ?: ($company?->sst ?: '3277876289057'));
        $vendorSst = $isSameCompanyAsBill
            ? ($bill->sst_number ?: ($company?->sst ?: 'S3437101-2'))
            : ($company?->sst ?: ($company?->gst ?: 'S3437101-2'));
        $vendorNo = $isSameCompanyAsBill
            ? ($bill->vendor_number ?: ($bill->agpr_vendor_no ?: ($companyPreferredVendorNo ?: '30368984')))
            : ($companyPreferredVendorNo ?: '30368984');

        $customerName = $bill->department ? ($bill->department->cost_center_description ?: $bill->department->name) : ($bill->department_name ?: 'The Directorate of Transit Trade Karachi');
        $customerAddress = $bill->department ? ($bill->department->city ?: 'Karachi') : ($bill->department_address ?: 'Karachi');
        $customerDept = $bill->department ? $bill->department->name : ($bill->department_name ?: 'Department of Stores');
        $customerPhone = $bill->department ? ($bill->department->contact_no ?: '') : ($bill->department_contact_no ?: '');

        $items = [];
        $grossTotal = 0.0;
        foreach ($bill->items as $item) {
            $qty = (float) $item->quantity;
            $basePrice = (float) $item->unit_price;
            $unitPrice = round($basePrice * $factor, 2);
            $oilAmt = (float) round((float) ($item->oil_amount ?? 0), 0, PHP_ROUND_HALF_UP);
            $brakeAmt = (float) round((float) ($item->brake_oil_amount ?? 0), 0, PHP_ROUND_HALF_UP);
            $accAmt = (float) round((float) ($item->accessories_amount ?? 0), 0, PHP_ROUND_HALF_UP);
            $storedLineTotal = (float) ($item->total_price ?? 0);
            $total = ($markupPercent <= 0.0001 && $storedLineTotal > 0)
                ? (float) round($storedLineTotal, 0, PHP_ROUND_HALF_UP)
                : (float) round(($qty * $unitPrice) + $oilAmt + $brakeAmt + $accAmt, 0, PHP_ROUND_HALF_UP);
            $grossTotal += $total;

            $items[] = [
                'name' => $item->item_name,
                'qty' => $qty,
                'unit' => $item->unit ?: 'Nos',
                'base_price' => $basePrice,
                'unit_price' => $unitPrice,
                'total_price' => $total,
                'item_date' => $item->item_date ? $item->item_date->format('Y-m-d') : null,
                'vehicle_type' => $item->vehicle_type,
                'vehicle_no' => $item->vehicle_no,
                'fuel_type' => $item->fuel_type,
                'premier_rate' => $item->premier_rate !== null ? (float) $item->premier_rate : null,
                'diesel_rate' => $item->diesel_rate !== null ? (float) $item->diesel_rate : null,
                'oil_amount' => $oilAmt,
                'brake_oil_amount' => $brakeAmt,
                'accessories_amount' => $accAmt,
            ];
        }

        $grossTotal = (float) round($grossTotal, 0, PHP_ROUND_HALF_UP);
        $taxInfo = $resolution['tax'] ?? [];
        $gstRate = (float) ($taxInfo['rate'] ?? 0.0);
        $hasStoredBillTax = ($markupPercent <= 0.0001)
            && empty($overrideTaxMode)
            && empty($taxInfo['is_tax_exempt'])
            && (float) ($bill->gst_amount ?? 0) > 0
            && abs($gstRate - (float) ($bill->gst_rate ?? 0)) < 0.02;
        $gstAmount = $gstRate > 0
            ? ($hasStoredBillTax ? (float) round((float) $bill->gst_amount, 0, PHP_ROUND_HALF_UP) : (float) round($grossTotal * ($gstRate / 100), 0, PHP_ROUND_HALF_UP))
            : 0.0;
        $taxDeduction = (!empty($resolution['is_simple_bill_only']) || $documentType === 'quotation')
            ? 0.0
            : (float) round((float) ($bill->tax_deduction ?? 0), 0, PHP_ROUND_HALF_UP);
        $grandTotal = (float) round(max(0, $grossTotal + $gstAmount - $taxDeduction), 0, PHP_ROUND_HALF_UP);
        $billingPeriodLabel = $resolver->billingPeriodLabel($bill);

        $targetSerialCompanyId = $company?->id ?: $bill->company_id;
        $matchedSerialRecord = ($targetSerialCompanyId && !empty($bill->bill_number))
            ? \App\Models\BillSerialNumber::withTrashed()
                ->where('company_id', $targetSerialCompanyId)
                ->where('bill_no', $bill->bill_number)
                ->first()
            : null;
        $serialNo = $matchedSerialRecord?->serial_no;
        $billNo = in_array($documentType, ['sales_tax_invoice', 'sindh_sales_tax_invoice'], true)
            ? ($serialNo ?: $bill->bill_number)
            : $bill->bill_number;

        return compact(
            'resolution',
            'vendorName',
            'vendorAddress',
            'vendorPhone',
            'vendorEmail',
            'vendorNtn',
            'vendorStrn',
            'vendorSst',
            'vendorNo',
            'customerName',
            'customerAddress',
            'customerDept',
            'customerPhone',
            'items',
            'grossTotal',
            'gstRate',
            'gstAmount',
            'taxDeduction',
            'grandTotal',
            'billingPeriodLabel',
            'billNo',
            'serialNo'
        );
    }

    public function print(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $company = $bill->company ?: Company::where('is_default', true)->first();
        $docType = $request->query('doc_type', 'invoice');

        if ($request->query('mode') !== 'cash_memo') {
            $allCompanies = Company::selectable()->get();
            $templateOptions = Company::templateOptions();
            $ctx = $this->prepareDocumentContext(
                $bill,
                $company,
                0.0,
                $docType,
                $request->query('tax_mode')
            );

            if ($ctx['resolution']['is_original_company_template']) {
                $request->query->set('company_id', $company->id);
                $request->query->set('doc_type', $docType);
                return $this->invoiceDesign($request, $bill);
            }
        }

        return view('bills.print', compact('bill'));
    }

    /**
     * Sales Tax Invoice (Company-specific SST/GST scan when available, or official ledger fallback)
     */
    public function salesTaxInvoice(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);
        $allCompanies = Company::selectable()->get();
        $companyId = $request->query('company_id', $bill->company_id);
        $company = $companyId
            ? ($allCompanies->firstWhere('id', $companyId) ?: Company::find($companyId))
            : ($bill->company ?: Company::where('is_default', true)->first());
        $isSindh = $request->query('scheme') === 'sindh';
        $docTypeKey = $isSindh ? 'sindh_sales_tax_invoice' : 'sales_tax_invoice';

        if ($request->query('mode') !== 'classic') {
            $templateOptions = Company::templateOptions();
            $ctx = $this->prepareDocumentContext(
                $bill,
                $company,
                0.0,
                $docTypeKey,
                $request->query('tax_mode')
            );

            $avail = $ctx['resolution']['available_documents'] ?? [];
            $supportsRequested = in_array($docTypeKey, $avail, true) || in_array('sales_tax_invoice', $avail, true);
            if (!empty($ctx['resolution']['is_original_company_template']) && $supportsRequested) {
                $request->query->set('company_id', $company->id);
                $request->query->set('doc_type', $docTypeKey);
                return $this->invoiceDesign($request, $bill);
            }
        }

        $taxInfo = app(CompanyTemplateResolver::class)->resolveTaxConfiguration($bill, $request->query('tax_mode'));
        $gstRate = (float) $taxInfo['rate'];

        $items = [];
        $totalQty = 0;
        $totalExclTax = 0;
        $totalGst = 0;
        $totalInclTax = 0;

        foreach ($bill->items as $item) {
            $qty = (float) $item->quantity;
            $unitPrice = (float) $item->unit_price;
            $valExcl = (float) round($qty * $unitPrice, 0, PHP_ROUND_HALF_UP);
            $gstAmount = $gstRate > 0 ? (float) round($valExcl * ($gstRate / 100), 0, PHP_ROUND_HALF_UP) : 0.0;
            $valIncl = (float) round($valExcl + $gstAmount, 0, PHP_ROUND_HALF_UP);

            $items[] = [
                'name' => $item->item_name,
                'qty' => $qty,
                'unit' => $item->unit ?: null,
                'unit_price' => $unitPrice,
                'val_excl_tax' => $valExcl,
                'gst_rate' => $gstRate,
                'gst_amount' => $gstAmount,
                'val_incl_tax' => $valIncl,
            ];

            $totalQty += $qty;
            $totalExclTax += $valExcl;
            $totalGst += $gstAmount;
            $totalInclTax += $valIncl;
        }

        return view('bills.sales_tax_invoice', compact('bill', 'company', 'items', 'totalQty', 'totalExclTax', 'totalGst', 'totalInclTax', 'gstRate', 'isSindh'));
    }

    /**
     * Sindh Sales Tax Invoice (15% SST scheme, company template when available).
     */
    public function sindhSalesTaxInvoice(Request $request, Bill $bill)
    {
        $request->query->set('scheme', 'sindh');
        $request->query->set('tax_mode', $request->query('tax_mode', 'sst_15'));

        return $this->salesTaxInvoice($request, $bill);
    }

    /**
     * Delivery Challan (company-specific archive template when available, otherwise bill-data document).
     */
    public function deliveryChallan(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $allCompanies = Company::selectable()->get();
        $companyId = $request->query('company_id', $bill->company_id);
        $company = $companyId
            ? ($allCompanies->firstWhere('id', $companyId) ?: Company::find($companyId))
            : ($bill->company ?: $allCompanies->first());

        $ctx = $this->prepareDocumentContext(
            $bill,
            $company,
            0.0,
            'delivery_challan',
            $request->query('tax_mode')
        );

        if (app(CompanyTemplateResolver::class)->resolveCompanyKey($company) === 'al_madina') {
            return view('bills.al_madina_document', array_merge($ctx, compact('bill', 'company'), [
                'documentType' => 'delivery_challan',
                'documentTitle' => 'DELIVERY CHALLAN',
                'printMode' => $request->query('print_mode') === 'body_only' ? 'body_only' : 'letterhead',
            ]));
        }

        if (
            !empty($ctx['resolution']['is_original_company_template'])
            && in_array('delivery_challan', $ctx['resolution']['available_documents'] ?? [], true)
        ) {
            $request->query->set('company_id', $company->id);
            $request->query->set('doc_type', 'delivery_challan');
            return $this->invoiceDesign($request, $bill);
        }

        return view('bills.document_certificate', array_merge($ctx, compact('bill', 'company'), [
            'documentType' => 'delivery_challan',
            'documentTitle' => 'Delivery Challan',
        ]));
    }

    /**
     * Work Completion Certificate generated from the saved bill, company and item data.
     */
    public function workCompletionCertificate(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $allCompanies = Company::selectable()->get();
        $companyId = $request->query('company_id', $bill->company_id);
        $company = $companyId
            ? ($allCompanies->firstWhere('id', $companyId) ?: Company::find($companyId))
            : ($bill->company ?: $allCompanies->first());

        $ctx = $this->prepareDocumentContext(
            $bill,
            $company,
            0.0,
            'work_completion',
            $request->query('tax_mode')
        );

        if (app(CompanyTemplateResolver::class)->resolveCompanyKey($company) === 'al_madina') {
            return view('bills.al_madina_document', array_merge($ctx, compact('bill', 'company'), [
                'documentType' => 'work_completion',
                'documentTitle' => 'WORK COMPLETION CERTIFICATE',
                'printMode' => $request->query('print_mode') === 'body_only' ? 'body_only' : 'letterhead',
            ]));
        }

        if (
            !empty($ctx['resolution']['is_original_company_template'])
            && in_array('work_completion', $ctx['resolution']['available_documents'] ?? [], true)
        ) {
            $request->query->set('company_id', $company->id);
            $request->query->set('doc_type', 'work_completion');
            return $this->invoiceDesign($request, $bill);
        }

        return view('bills.document_certificate', array_merge($ctx, compact('bill', 'company'), [
            'documentType' => 'work_completion',
            'documentTitle' => 'Work Completion Certificate',
        ]));
    }

    /**
     * Al Madina Enterprises Bill / Cash Memo (exclusive template).
     */
    public function billCashMemo(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $allCompanies = Company::selectable()->get();
        $companyId = $request->query('company_id', $bill->company_id);
        $company = $companyId
            ? ($allCompanies->firstWhere('id', $companyId) ?: Company::find($companyId))
            : ($bill->company ?: $allCompanies->first());

        // This template is scoped strictly to Al Madina Enterprises.
        if (app(CompanyTemplateResolver::class)->resolveCompanyKey($company) !== 'al_madina') {
            return redirect()->route('bills.print', $bill);
        }

        $ctx = $this->prepareDocumentContext(
            $bill,
            $company,
            0.0,
            'invoice',
            $request->query('tax_mode')
        );

        return view('bills.al_madina_document', array_merge($ctx, compact('bill', 'company'), [
            'documentType' => 'bill_cash_memo',
            'documentTitle' => 'BILL / CASH MEMO',
            'printMode' => $request->query('print_mode') === 'body_only' ? 'body_only' : 'letterhead',
        ]));
    }

    /**
     * Map Print Studio document key to CompanyTemplateResolver document type.
     */
    private function mapStudioDocType(string $docKey): string
    {
        return match ($docKey) {
            'sales_tax_invoice' => 'sales_tax_invoice',
            'sindh_sales_tax_invoice' => 'sindh_sales_tax_invoice',
            'delivery_challan' => 'delivery_challan',
            'work_completion' => 'work_completion',
            'comparative_statement' => 'comparative_statement',
            'quotation' => 'quotation',
            default => 'invoice',
        };
    }

    /**
     * Unified Print Preview Studio (replaces old quotation-only view while keeping URL & vendor_num compatibility).
     */
    public function quotation(Request $request, Bill $bill, $vendor_num = 1)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);
        $allCompanies = Company::selectable()->orderBy('id')->get();
        $resolver = app(CompanyTemplateResolver::class);

        $vendorNum = (int) $vendor_num;
        if (!in_array($vendorNum, [1, 2, 3], true)) {
            $vendorNum = 1;
        }

        $billCompany = $bill->company ?: ($allCompanies->firstWhere('is_default', true) ?: $allCompanies->first());

        $chosenCompanyId = $request->query('quotation_company_id', $request->query('company_id'));
        $chosenCompany = $chosenCompanyId
            ? ($allCompanies->firstWhere('id', $chosenCompanyId) ?: Company::find($chosenCompanyId))
            : null;

        if (!$chosenCompany) {
            if ($vendorNum === 1) {
                $chosenCompany = $billCompany;
            } elseif ($vendorNum === 2) {
                $chosenCompany = $allCompanies->where('id', '!=', $bill->company_id)->skip(0)->first() ?: $allCompanies->first();
            } else {
                $chosenCompany = $allCompanies->where('id', '!=', $bill->company_id)->skip(1)->first()
                    ?: $allCompanies->where('id', '!=', $bill->company_id)->first()
                    ?: $allCompanies->first();
            }
        }

        $markupPercent = $request->has('markup')
            ? max(0.0, (float) $request->query('markup', 0))
            : 0.0;

        $taxModeOverride = $request->query('tax_mode');
        $availableDocs = $resolver->availableDocumentsForBill($bill, $billCompany, $taxModeOverride);
        $validDocKeys = array_column($availableDocs, 'key');

        $requestedDoc = $request->query('doc');
        if ($requestedDoc === 'quotation') {
            $activeDocKey = 'quotation';
        } elseif ($requestedDoc && in_array($requestedDoc, $validDocKeys, true)) {
            $activeDocKey = $requestedDoc;
        } elseif ($vendorNum > 1 || $request->has('company_id')) {
            $activeDocKey = 'quotation';
        } else {
            $activeDocKey = $availableDocs[0]['key'] ?? 'bill';
        }

        $primaryCompany = ($activeDocKey === 'quotation') ? $chosenCompany : $billCompany;
        $primaryMarkup = ($activeDocKey === 'quotation') ? $markupPercent : 0.0;
        $ctx = $this->prepareDocumentContext(
            $bill,
            $primaryCompany,
            $primaryMarkup,
            $this->mapStudioDocType($activeDocKey),
            $taxModeOverride
        );

        $printMode = $request->query('print_mode') === 'body_only' ? 'body_only' : 'letterhead';
        $showStamp = $request->boolean('stamp');
        $slotCompanies = self::resolveSlotCompanies($bill, $allCompanies);
        $isAlMehran = $resolver->isAlMehranGasoline($billCompany);

        $quotationCtx = $this->prepareDocumentContext(
            $bill,
            $chosenCompany,
            $markupPercent,
            'quotation',
            $taxModeOverride
        );

        $activeDocMeta = collect($availableDocs)->firstWhere('key', $activeDocKey) ?? [
            'key' => $activeDocKey,
            'label' => $activeDocKey === 'quotation' ? 'Quotation' : 'Bill / Invoice',
            'orientation' => ($activeDocKey === 'comparative_statement' || $isAlMehran) ? 'landscape' : 'portrait',
        ];

        $initialPrimaryHtml = view('bills.partials.preview_fragment', array_merge($ctx, compact(
            'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum', 'markupPercent'
        ), ['company' => $primaryCompany, 'docType' => $this->mapStudioDocType($activeDocKey)]))->render();

        $initialQuotationHtml = view('bills.partials.preview_fragment', array_merge($quotationCtx, compact(
            'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum', 'markupPercent'
        ), ['company' => $chosenCompany, 'docType' => 'quotation']))->render();

        return view('bills.quotation', array_merge($ctx, [
            'bill' => $bill,
            'company' => $primaryCompany,
            'billCompany' => $billCompany,
            'chosenCompany' => $chosenCompany,
            'allCompanies' => $allCompanies,
            'slotCompanies' => $slotCompanies,
            'availableDocs' => $availableDocs,
            'activeDocKey' => $activeDocKey,
            'activeDocMeta' => $activeDocMeta,
            'isAlMehran' => $isAlMehran,
            'vendorNum' => $vendorNum,
            'markupPercent' => $markupPercent,
            'printMode' => $printMode,
            'showStamp' => $showStamp,
            'initialPrimaryHtml' => $initialPrimaryHtml,
            'initialQuotationHtml' => $initialQuotationHtml,
            'totalGross' => $ctx['grossTotal'],
            'useLetterheadMode' => $printMode === 'letterhead',
            'showUnitColumn' => $primaryCompany?->show_unit_column ?? true,
            'showSrColumn' => $primaryCompany?->show_sr_column ?? true,
            'totalLayout' => $primaryCompany?->total_layout ?: 'auto',
            'totalLayoutOptions' => Company::totalLayoutOptions(),
        ]));
    }

    /**
     * Live AJAX endpoint for Print Preview Studio document/company switching.
     */
    public function previewDocument(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);
        $allCompanies = Company::selectable()->orderBy('id')->get();
        $resolver = app(CompanyTemplateResolver::class);

        $billCompany = $bill->company ?: ($allCompanies->firstWhere('is_default', true) ?: $allCompanies->first());
        $overrideCompanyId = $request->query('company_id');
        if ($overrideCompanyId) {
            $billCompany = ($allCompanies->firstWhere('id', $overrideCompanyId) ?: Company::find($overrideCompanyId)) ?: $billCompany;
        }
        $taxModeOverride = $request->query('tax_mode');
        $availableDocs = $resolver->availableDocumentsForBill($bill, $billCompany, $taxModeOverride);
        $validDocKeys = array_column($availableDocs, 'key');

        $rawDoc = (string) $request->query('doc', $request->query('doc_type', $availableDocs[0]['key'] ?? 'bill'));
        if ($rawDoc === 'invoice') {
            $rawDoc = 'bill';
        }
        if ($rawDoc !== 'quotation' && !in_array($rawDoc, $validDocKeys, true)) {
            $rawDoc = $availableDocs[0]['key'] ?? 'bill';
        }
        $docKey = $rawDoc;

        $qCompanyId = $request->query('quotation_company_id', $request->query('company_id'));
        $quotationCompany = $qCompanyId
            ? ($allCompanies->firstWhere('id', $qCompanyId) ?: Company::find($qCompanyId))
            : $billCompany;
        $quotationCompany = $quotationCompany ?: $billCompany;

        $markupPercent = max(0.0, (float) $request->query('markup', 0));
        $printMode = $request->query('print_mode') === 'letterhead' ? 'letterhead' : 'body_only';
        $showStamp = $request->boolean('stamp');
        $vendorNum = 1;

        $primaryCompany = ($docKey === 'quotation') ? $quotationCompany : $billCompany;
        $primaryMarkup = ($docKey === 'quotation') ? $markupPercent : 0.0;
        $mappedType = $this->mapStudioDocType($docKey);

        $primaryCtx = $this->prepareDocumentContext(
            $bill,
            $primaryCompany,
            $primaryMarkup,
            $mappedType,
            $taxModeOverride
        );

        $primaryHtml = view('bills.partials.preview_fragment', array_merge($primaryCtx, compact(
            'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum'
        ), [
            'markupPercent' => $primaryMarkup,
            'company' => $primaryCompany,
            'docType' => $mappedType,
        ]))->render();

        $quotationHtml = '';
        if ($docKey !== 'quotation') {
            $qCtx = $this->prepareDocumentContext(
                $bill,
                $quotationCompany,
                $markupPercent,
                'quotation',
                $taxModeOverride
            );
            $quotationHtml = view('bills.partials.preview_fragment', array_merge($qCtx, compact(
                'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum', 'markupPercent'
            ), [
                'company' => $quotationCompany,
                'docType' => 'quotation',
            ]))->render();
        }

        $docMeta = collect($availableDocs)->firstWhere('key', $docKey) ?? [
            'label' => $docKey === 'quotation' ? 'Quotation' : 'Invoice Bill',
            'orientation' => ($docKey === 'comparative_statement' || $resolver->isAlMehranGasoline($primaryCompany)) ? 'landscape' : 'portrait',
        ];

        $lh = $primaryCtx['resolution']['official_letterhead'] ?? null;
        $natH = 220;
        $natF = 110;
        if (!empty($lh['header_image_url'])) {
            $abs = public_path(ltrim(str_replace(asset(''), '', $lh['header_image_url']), '/'));
            if (is_file($abs) && ($sz = @getimagesize($abs)) && $sz[0] > 0) {
                $natH = (int) round($sz[1] * (820 / $sz[0]));
            }
        }
        if (!empty($lh['footer_image_url'])) {
            $absF = public_path(ltrim(str_replace(asset(''), '', $lh['footer_image_url']), '/'));
            if (is_file($absF) && ($szF = @getimagesize($absF)) && $szF[0] > 0) {
                $natF = (int) round($szF[1] * (820 / $szF[0]));
            }
        }

        return response()->json([
            'html' => $primaryHtml,
            'quotation_html' => $quotationHtml,
            'doc_key' => $docKey,
            'doc_label' => $docMeta['label'],
            'orientation' => $docMeta['orientation'],
            'tax_badge' => $primaryCtx['resolution']['tax']['label'] ?? 'Without Tax',
            'company_name' => $primaryCtx['vendorName'],
            'quotation_company_name' => $quotationCompany?->company_name ?? '',
            'has_stamp' => !empty($primaryCtx['resolution']['stamp']['available']),
            'nat_header_h' => $natH,
            'nat_footer_h' => $natF,
        ]);
    }

    /**
     * Resolve actual companies mapped to the 3 quotation rate slots (1 = Default/Bill company, 2 = +5%, 3 = +8%).
     */
    public static function resolveSlotCompanies(Bill $bill, $allCompanies): array
    {
        $slot1 = $bill->company ?: ($allCompanies->firstWhere('is_default', true) ?: $allCompanies->first());
        $others = $slot1 ? $allCompanies->where('id', '!=', $slot1->id)->values() : $allCompanies->values();
        $slot2 = $others->get(0) ?: $slot1;
        $slot3 = $others->get(1) ?: ($others->get(0) ?: $slot1);

        return [
            1 => $slot1,
            2 => $slot2,
            3 => $slot3,
        ];
    }

    /**
     * 3-Vendor Comparative Statement (CS) Sheet
     */
    public function comparativeStatement(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $allCompanies = \App\Models\Company::selectable()->get();

        // Resolve Company 1
        $c1Id = $request->query('c1', $bill->company_id);
        $company1 = $c1Id ? $allCompanies->firstWhere('id', $c1Id) : ($bill->company ?: $allCompanies->first());

        // Resolve Company 2
        $c2Id = $request->query('c2');
        if ($c2Id) {
            $company2 = $allCompanies->firstWhere('id', $c2Id);
        } else {
            $company2 = $allCompanies->where('id', '!=', $company1?->id)->skip(0)->first() ?: $allCompanies->first();
        }

        // Resolve Company 3
        $c3Id = $request->query('c3');
        if ($c3Id) {
            $company3 = $allCompanies->firstWhere('id', $c3Id);
        } else {
            $company3 = $allCompanies->where('id', '!=', $company1?->id)->where('id', '!=', $company2?->id)->first() 
                ?: $allCompanies->where('id', '!=', $company1?->id)->first() 
                ?: $allCompanies->first();
        }

        $vendor1Name = $company1?->company_name ?: ($bill->vendor ? ($bill->vendor->company_name ?: $bill->vendor->name) : 'M/S. COMZON');
        $vendor2Name = $company2?->company_name ?: 'M/S. BuildWell Engineering & Construction';
        $vendor3Name = $company3?->company_name ?: 'M/S. Apex IT Solutions & Technologies';

        $items = [];
        $totalQ1 = 0;
        $totalQ2 = 0;
        $totalQ3 = 0;

        foreach ($bill->items as $item) {
            $qty = (float) $item->quantity;
            $rate1 = (float) $item->unit_price;
            $tot1 = round($qty * $rate1, 2);

            $rate2 = round($rate1 * 1.05, 2);
            $tot2 = round($qty * $rate2, 2);

            $rate3 = round($rate1 * 1.08, 2);
            $tot3 = round($qty * $rate3, 2);

            $items[] = [
                'name' => $item->item_name,
                'unit' => $item->unit ?: 'Nos',
                'qty' => $qty,
                'rate1' => $rate1,
                'tot1' => $tot1,
                'rate2' => $rate2,
                'tot2' => $tot2,
                'rate3' => $rate3,
                'tot3' => $tot3,
            ];

            $totalQ1 += $tot1;
            $totalQ2 += $tot2;
            $totalQ3 += $tot3;
        }

        $taxInfo = app(CompanyTemplateResolver::class)->resolveTaxConfiguration($bill, $request->query('tax_mode'));
        $gstRate = (float) ($taxInfo['rate'] ?? 0.0);
        $showTaxRow = empty($taxInfo['is_tax_exempt']) && $gstRate > 0;
        $taxLabel = $taxInfo['short_label'] ?? ($taxInfo['label'] ?? ($gstRate . '% Tax'));

        $gst1 = $showTaxRow ? round($totalQ1 * ($gstRate / 100), 2) : 0.0;
        $net1 = $totalQ1 + $gst1;

        $gst2 = $showTaxRow ? round($totalQ2 * ($gstRate / 100), 2) : 0.0;
        $net2 = $totalQ2 + $gst2;

        $gst3 = $showTaxRow ? round($totalQ3 * ($gstRate / 100), 2) : 0.0;
        $net3 = $totalQ3 + $gst3;

        return view('bills.comparative_statement', compact(
            'bill', 'vendor1Name', 'vendor2Name', 'vendor3Name', 'company1', 'company2', 'company3',
            'allCompanies', 'items', 'totalQ1', 'totalQ2', 'totalQ3', 'gstRate', 'showTaxRow', 'taxLabel',
            'gst1', 'gst2', 'gst3', 'net1', 'net2', 'net3'
        ));
    }

    /**
     * Company-Specific Original Invoice Design (or fallback to 7-Pattern Gallery Theme)
     */
    public function invoiceDesign(Request $request, Bill $bill, $template = null)
    {
        $user = Auth::user();
        if ($user && $user->isVendor() && $bill->vendor_id !== $user->id) {
            abort(403, 'Unauthorized.');
        }

        $bill->load(['tender', 'vendor', 'company', 'department', 'creator', 'items']);

        $allCompanies = Company::selectable()->orderBy('id')->get();
        $templateOptions = Company::templateOptions();
        $resolver = app(CompanyTemplateResolver::class);

        $billCompany = $bill->company ?: ($allCompanies->firstWhere('is_default', true) ?: $allCompanies->first());
        $overrideCompanyId = $request->query('company_id');
        $selectedBillingCompany = $overrideCompanyId
            ? ($allCompanies->firstWhere('id', $overrideCompanyId) ?: Company::find($overrideCompanyId))
            : $billCompany;
        $selectedBillingCompany = $selectedBillingCompany ?: $billCompany;

        $qCompanyId = $request->query('quotation_company_id');
        $chosenCompany = $qCompanyId
            ? ($allCompanies->firstWhere('id', $qCompanyId) ?: Company::find($qCompanyId))
            : $selectedBillingCompany;
        $chosenCompany = $chosenCompany ?: $selectedBillingCompany;

        $taxModeOverride = $request->query('tax_mode');
        $availableDocs = $resolver->availableDocumentsForBill($bill, $selectedBillingCompany, $taxModeOverride);
        $validDocKeys = array_column($availableDocs, 'key');

        $rawDoc = (string) $request->query('doc_type', $request->query('doc', $availableDocs[0]['key'] ?? 'bill'));
        if ($rawDoc === 'invoice') {
            $rawDoc = 'bill';
        }
        if ($rawDoc !== 'quotation' && !in_array($rawDoc, $validDocKeys, true)) {
            $rawDoc = $availableDocs[0]['key'] ?? 'bill';
        }
        $activeDocKey = $rawDoc;

        $overrideGalleryTemplate = $template ?: $request->query('template');
        $markupPercent = max(0.0, (float) $request->query('markup', 0));
        $printMode = $request->query('print_mode') === 'letterhead' ? 'letterhead' : 'body_only';
        $showStamp = $request->boolean('stamp');
        $includeQuotation = $request->query('include_quotation', '1') !== '0';
        $vendorNum = 1;

        if ($request->has('docs')) {
            $requestedDocs = array_map('trim', explode(',', (string) $request->query('docs', '')));
            $defaultSelectedDocs = array_values(array_intersect($validDocKeys, $requestedDocs));
        } else {
            $defaultSelectedDocs = $validDocKeys;
        }

        $initialDocsData = [];
        foreach ($availableDocs as $docOpt) {
            $dKey = $docOpt['key'];
            $mType = $this->mapStudioDocType($dKey);
            $dCtx = $this->prepareDocumentContext(
                $bill,
                $selectedBillingCompany,
                0.0,
                $mType,
                $taxModeOverride,
                $overrideGalleryTemplate
            );
            $dHtml = view('bills.partials.preview_fragment', array_merge($dCtx, compact(
                'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum'
            ), [
                'markupPercent' => 0.0,
                'company' => $selectedBillingCompany,
                'docType' => $mType,
            ]))->render();

            $initialDocsData[$dKey] = [
                'key' => $dKey,
                'label' => $docOpt['label'],
                'orientation' => $docOpt['orientation'] ?? 'portrait',
                'html' => $dHtml,
            ];
        }

        $primaryCompany = ($activeDocKey === 'quotation') ? $chosenCompany : $selectedBillingCompany;
        $primaryMarkup = ($activeDocKey === 'quotation') ? $markupPercent : 0.0;
        $mappedDocType = $this->mapStudioDocType($activeDocKey);

        $ctx = $this->prepareDocumentContext(
            $bill,
            $primaryCompany,
            $primaryMarkup,
            $mappedDocType,
            $taxModeOverride,
            $overrideGalleryTemplate
        );

        $quotationCtx = $this->prepareDocumentContext(
            $bill,
            $chosenCompany,
            $markupPercent,
            'quotation',
            $taxModeOverride
        );

        $initialQuotationHtml = view('bills.partials.preview_fragment', array_merge($quotationCtx, compact(
            'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum', 'markupPercent'
        ), [
            'company' => $chosenCompany,
            'docType' => 'quotation',
        ]))->render();

        $initialPrimaryHtml = ($activeDocKey === 'quotation')
            ? $initialQuotationHtml
            : ($initialDocsData[$activeDocKey]['html'] ?? view('bills.partials.preview_fragment', array_merge($ctx, compact(
                'bill', 'allCompanies', 'printMode', 'showStamp', 'vendorNum'
            ), [
                'markupPercent' => $primaryMarkup,
                'company' => $primaryCompany,
                'docType' => $mappedDocType,
            ]))->render());

        $isAlMehran = $resolver->isAlMehranGasoline($selectedBillingCompany);
        $activeDocMeta = collect($availableDocs)->firstWhere('key', $activeDocKey) ?? [
            'key' => $activeDocKey,
            'label' => $activeDocKey === 'quotation' ? 'Quotation' : 'Invoice Bill',
            'orientation' => ($activeDocKey === 'comparative_statement' || $isAlMehran) ? 'landscape' : 'portrait',
        ];

        $activeTemplate = $ctx['resolution']['is_original_company_template']
            ? $ctx['resolution']['company_key']
            : ($ctx['resolution']['fallback_template'] ?: 'navy_wave');
        $company = $selectedBillingCompany;

        return view('bills.invoice_design', array_merge($ctx, compact(
            'bill',
            'company',
            'selectedBillingCompany',
            'chosenCompany',
            'allCompanies',
            'templateOptions',
            'availableDocs',
            'defaultSelectedDocs',
            'activeDocKey',
            'activeDocMeta',
            'isAlMehran',
            'activeTemplate',
            'markupPercent',
            'printMode',
            'showStamp',
            'includeQuotation',
            'initialDocsData',
            'initialPrimaryHtml',
            'initialQuotationHtml'
        )));
    }

    public function updateStatus(Request $request, Bill $bill)
    {
        $user = Auth::user();
        if (!$user->isAdmin() && !$user->isEvaluator()) {
            abort(403, 'Only administration or department evaluators can change bill status.');
        }

        $validated = $request->validate([
            'status' => 'required|in:pending,draft,approved,confirmed,verified_by_dept,paid,rejected',
            'payment_reference' => 'nullable|string|max:100',
        ]);

        $st = $validated['status'];
        if ($st === 'draft') $st = 'pending';
        if ($st === 'confirmed') $st = 'approved';

        $updateData = ['status' => $st];

        if ($st === 'paid') {
            $updateData['paid_at'] = now();
            $updateData['payment_reference'] = $validated['payment_reference'] ?? ('PAY-' . strtoupper(Str::random(8)));
        } else {
            $updateData['paid_at'] = null;
        }

        $oldStatus = $bill->status;
        $bill->update($updateData);

        \App\Models\ActivityLog::record(
            action: 'status_changed',
            module: 'Bills',
            description: "Updated Bill #{$bill->bill_number} status from [{$oldStatus}] to [{$st}].",
            subject: $bill,
            properties: [
                'bill_number' => $bill->bill_number,
                'old_status' => $oldStatus,
                'new_status' => $st,
                'payment_reference' => $updateData['payment_reference'] ?? null,
            ]
        );

        \App\Services\NotificationService::billStatusChanged($bill, $oldStatus, $st);

        $statusLabel = $st === 'approved' ? 'Confirmed' : ($st === 'pending' ? 'Draft' : ucfirst($st));
        return back()->with('success', 'Bill status updated to: ' . $statusLabel);
    }

    /**
     * Daily Billing Report - Filter by Date, Quarter, Head, Cost Center, Vendor & Department
     */
    public function dailyReport(Request $request)
    {
        $user = Auth::user();
        $query = Bill::with(['department', 'company', 'vendor', 'items']);

        if ($user && $user->isVendor()) {
            $query->where('vendor_id', $user->id);
        }

        // Single date filter (e.g. 20th, 21st, 22nd...) or Date Range
        $selectedDate = $request->get('date');
        $dateFrom = $request->get('date_from');
        $dateTo = $request->get('date_to');

        if ($request->filled('date')) {
            $query->whereDate('invoice_date', $selectedDate);
        } elseif ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('invoice_date', [$dateFrom, $dateTo]);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('invoice_date', '>=', $dateFrom);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('invoice_date', '<=', $dateTo);
        }

        // Quarter filter
        if ($request->filled('quarter')) {
            $query->where('quarter', $request->quarter);
        }

        // Department filter
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        // Cost Centre filter
        if ($request->filled('cost_center')) {
            $cc = trim((string) $request->cost_center);
            $query->where(function ($q) use ($cc) {
                $q->where('cost_center', $cc)
                  ->orWhereHas('department', fn ($dq) => $dq->where('code', $cc));
            });
        }

        // Head of Account (Code) filter
        if ($request->filled('head_code')) {
            $hc = trim((string) $request->head_code);
            $query->where(function ($q) use ($hc) {
                $q->where('head_code', $hc)
                  ->orWhere('head_of_account', 'like', "{$hc}%");
            });
        }

        // Head Description filter
        if ($request->filled('head_description')) {
            $hd = trim((string) $request->head_description);
            $query->where('head_description', $hd);
        }

        // Company / Vendor filter
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }

        // Search Keyword
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('bill_number', 'like', "%{$s}%")
                  ->orWhere('head_code', 'like', "%{$s}%")
                  ->orWhere('head_description', 'like', "%{$s}%")
                  ->orWhere('head_of_account', 'like', "%{$s}%")
                  ->orWhere('cost_center', 'like', "%{$s}%")
                  ->orWhere('remarks', 'like', "%{$s}%")
                  ->orWhereHas('company', fn($cq) => $cq->where('company_name', 'like', "%{$s}%"))
                  ->orWhereHas('department', fn($dq) => $dq->where('name', 'like', "%{$s}%")->orWhere('code', 'like', "%{$s}%"));
            });
        }

        $allBills = (clone $query)->orderBy('invoice_date', 'desc')->orderBy('id', 'desc')->get();
        $bills = (clone $query)->orderBy('invoice_date', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();

        $stats = [
            'total_count' => $allBills->count(),
            'total_amount' => $allBills->sum(fn($b) => (float)($b->net_amount ?: $b->gross_amount)),
            'dispatched_count' => $allBills->whereNotNull('dispatch_date')->count(),
            'pending_dispatch_count' => $allBills->whereNull('dispatch_date')->count(),
        ];

        $departments = Department::where('status', 'active')->orderBy('name')->get();
        $companies = \App\Models\Company::selectable()->get();
        $quarters = ['1st Qtr', '2nd Qtr', '3rd Qtr', '4th Qtr'];
        $costCentres = Bill::query()
            ->leftJoin('departments', 'bills.department_id', '=', 'departments.id')
            ->selectRaw('COALESCE(NULLIF(TRIM(bills.cost_center), ""), departments.code) as cc')
            ->get()
            ->pluck('cc')
            ->filter()
            ->unique()
            ->sort()
            ->values();
        $headCodes = Bill::query()->pluck('head_code')->filter()->map(fn($v) => trim((string)$v))->unique()->sort()->values();
        $headDescriptions = Bill::query()->pluck('head_description')->filter()->map(fn($v) => trim((string)$v))->unique()->sort()->values();

        return view('bills.daily_report', compact('bills', 'allBills', 'stats', 'departments', 'companies', 'quarters', 'costCentres', 'headCodes', 'headDescriptions', 'selectedDate', 'dateFrom', 'dateTo'));
    }

    /**
     * Export Daily Billing Report to Excel (.xls) or CSV
     */
    public function exportDailyReport(Request $request)
    {
        $user = Auth::user();
        $query = Bill::with(['department', 'company', 'vendor']);

        if ($user && $user->isVendor()) {
            $query->where('vendor_id', $user->id);
        }

        if ($request->filled('date')) {
            $query->whereDate('invoice_date', $request->date);
        } elseif ($request->filled('date_from') && $request->filled('date_to')) {
            $query->whereBetween('invoice_date', [$request->date_from, $request->date_to]);
        } elseif ($request->filled('date_from')) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        } elseif ($request->filled('date_to')) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        if ($request->filled('quarter')) {
            $query->where('quarter', $request->quarter);
        }
        if ($request->filled('cost_center')) {
            $cc = trim((string) $request->cost_center);
            $query->where(function ($q) use ($cc) {
                $q->where('cost_center', $cc)
                  ->orWhereHas('department', fn ($dq) => $dq->where('code', $cc));
            });
        }
        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('head_code')) {
            $hc = trim((string) $request->head_code);
            $query->where(function ($q) use ($hc) {
                $q->where('head_code', $hc)
                  ->orWhere('head_of_account', 'like', "{$hc}%");
            });
        }
        if ($request->filled('head_description')) {
            $query->where('head_description', trim((string) $request->head_description));
        }
        if ($request->filled('company_id')) {
            $query->where('company_id', $request->company_id);
        }
        if ($request->filled('search')) {
            $s = trim($request->search);
            $query->where(function ($q) use ($s) {
                $q->where('bill_number', 'like', "%{$s}%")
                  ->orWhere('head_code', 'like', "%{$s}%")
                  ->orWhere('head_description', 'like', "%{$s}%")
                  ->orWhere('head_of_account', 'like', "%{$s}%")
                  ->orWhere('cost_center', 'like', "%{$s}%")
                  ->orWhere('remarks', 'like', "%{$s}%");
            });
        }

        $bills = $query->orderBy('invoice_date', 'asc')->orderBy('id', 'asc')->get();

        $format = strtolower($request->get('format', 'xls'));
        $dateSuffix = $request->filled('date') ? $request->date : ($request->filled('date_from') ? ($request->date_from . '_to_' . $request->date_to) : date('d-M-Y'));
        $fileName = 'Daily_Billing_Report_' . $dateSuffix . '.' . ($format === 'csv' ? 'csv' : 'xls');

        if ($format === 'csv') {
            $headers = [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            ];

            return response()->stream(function () use ($bills) {
                $file = fopen('php://output', 'w');
                // Output UTF-8 BOM so Excel opens it with proper encoding
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));

                // Exact Columns Matching Image
                fputcsv($file, [
                    'Sr #',
                    'Bill Create Date',
                    'Bill #',
                    'Quarter',
                    'Head of Account',
                    'Head of Account Description',
                    'Cost Center',
                    'Department Name',
                    'GST/SST',
                    'Amount',
                    'Vendor Name',
                    'Bill Dispatch Date',
                    'Remarks',
                ]);

                $sr = 1;
                $totalAmount = 0;
                foreach ($bills as $b) {
                    $amt = (float) ($b->net_amount ?: $b->gross_amount);
                    $totalAmount += $amt;
                    fputcsv($file, [
                        $sr++,
                        $b->formatted_create_date,
                        $b->bill_number,
                        $b->quarter_display,
                        $b->head_code_display,
                        $b->head_description_display,
                        $b->cost_center_code_display,
                        $b->department_name_display,
                        $b->gst_display,
                        number_format($amt),
                        $b->vendor_name_display,
                        $b->formatted_dispatch_date,
                        $b->remarks ?: '',
                    ]);
                }

                // Total Row
                fputcsv($file, [
                    'Total',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    '',
                    number_format($totalAmount),
                    '',
                    '',
                    '',
                ]);

                fclose($file);
            }, 200, $headers);
        }

        // HTML Excel Spreadsheet with styled peach header #f5c6a5, borders & exact cell alignment
        return response()->view('bills.export_excel', compact('bills'), 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Content-Disposition' => "attachment; filename=\"{$fileName}\"",
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ]);
    }

    /**
     * Quick Update Dispatch Date & Remarks for a Bill
     */
    public function quickUpdateDispatch(Request $request, Bill $bill)
    {
        $validated = $request->validate([
            'dispatch_date' => 'nullable|date|before_or_equal:today',
            'remarks' => 'nullable|string|max:255',
            'quarter' => 'nullable|string|max:50',
            'head_code' => 'nullable|string|max:50',
            'head_description' => 'nullable|string|max:255',
        ], [
            'dispatch_date.before_or_equal' => 'Dispatch date cannot be in the future.',
        ]);

        // Allow selecting historical / full-month dispatch dates freely (bills physically dispatched earlier).

        $oldValues = [
            'dispatch_date' => $bill->dispatch_date?->format('Y-m-d'),
            'remarks' => $bill->remarks,
            'quarter' => $bill->quarter,
        ];

        $bill->update($validated);

        \App\Models\ActivityLog::record(
            action: 'dispatch_updated',
            module: 'Bills',
            description: "Updated dispatch details for Bill #{$bill->bill_number}.",
            subject: $bill,
            properties: [
                'bill_number' => $bill->bill_number,
                'old' => $oldValues,
                'new' => $validated,
            ]
        );

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Bill dispatch details updated successfully.',
                'bill' => $bill,
            ]);
        }

        return back()->with('success', "Bill #{$bill->bill_number} dispatch & remarks updated successfully.");
    }

    /**
     * Synchronize annual head expenditure and remaining balance cleanly without overwriting imported quarterly statement expenditures.
     */
    private function adjustBudgetHeadExpenditure(\App\Models\DepartmentBudgetHead $head, float $delta, ?string $quarterLabel = null): void
    {
        if (abs($delta) < 0.0001) {
            return;
        }

        if ($head->client_released_balance !== null) {
            $head->update([
                'client_released_balance' => round(max(0, (float) $head->client_released_balance - $delta), 2),
            ]);
        }

        // Preserve DepartmentBudgetHeadQuarter::expenditure strictly as imported/updated in quarterly sheets;
        // reconcile annual head expenditure as max(active bills, sum of imported quarter expenditures)
        if ($head->quarters()->exists()) {
            app(\App\Services\QuarterlyBudgetImportService::class)->reconcileHeadTotals($head);
        } else {
            $head->update([
                'expenditure' => round(max(0, (float) $head->expenditure + $delta), 2),
            ]);
        }
    }
}
