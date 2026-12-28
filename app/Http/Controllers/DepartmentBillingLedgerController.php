<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BillItem;
use App\Models\Company;
use App\Models\Department;
use App\Models\DepartmentBillingLedgerEntry;
use App\Models\DepartmentBudgetHeadQuarter;
use App\Services\CompanyTemplateResolver;
use App\Services\DepartmentBillingLedgerImportService;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DepartmentBillingLedgerController extends Controller
{
    public function index(Request $request)
    {
        $allRows = $this->buildUnifiedLedgerRows();
        $selectedCostCenter = trim((string) $request->query('cost_center', ''));

        $deptOptionsSource = $selectedCostCenter !== ''
            ? $allRows->where('cost_center', $selectedCostCenter)
            : $allRows;

        $distinctOptions = [
            'financial_year' => $allRows->pluck('financial_year')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'cost_center' => $allRows->pluck('cost_center')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'short_name' => $deptOptionsSource->pluck('short_name')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'head_of_account' => $allRows->pluck('head_of_account')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'head_description' => $allRows->pluck('head_description')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'organization' => $allRows->pluck('organization')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'quarter' => $allRows->pluck('quarter')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'description' => $allRows->pluck('description')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'vendor_name' => $allRows->pluck('vendor_name')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
            'tax_info' => $allRows->pluck('tax_info')->filter(fn ($v) => $v !== '' && $v !== '-')->unique()->sort()->values(),
        ];

        $filteredRows = $this->applyFiltersAndSort($allRows, $request);

        // Dynamic Summary Metrics matching filtered results (PDF Specification 3.2 & 4)
        $totalBilledEntries = $filteredRows->count();
        $activeCostCenters = $filteredRows->pluck('cost_center')
            ->filter(fn ($v) => $v !== '' && $v !== '-')
            ->unique()
            ->count();
        $financialYearsCount = $filteredRows->pluck('financial_year')
            ->filter(fn ($v) => $v !== '' && $v !== '-')
            ->unique()
            ->count();

        $lastImportLog = ActivityLog::where('module', 'Billing Ledger')
            ->where('action', 'imported')
            ->latest()
            ->first();
        $latestEntry = DepartmentBillingLedgerEntry::latest('created_at')->first();
        $latestBillItem = BillItem::latest('created_at')->first();

        $lastImportDate = $lastImportLog?->created_at
            ?? $latestEntry?->created_at
            ?? $latestBillItem?->created_at;
        $lastImportSub = $lastImportLog
            ? (($lastImportLog->properties['count'] ?? 0) . ' items imported via bulk batch')
            : ($totalBilledEntries > 0 ? ($totalBilledEntries . ' active ledger rows synced') : 'No ledger records imported yet');

        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 15, 25, 50, 100], true)) {
            $perPage = 10;
        }
        $page = max(1, (int) $request->query('page', 1));
        $sliced = $filteredRows->forPage($page, $perPage)->values();
        $ledgerRows = new LengthAwarePaginator(
            $sliced,
            $filteredRows->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->query(),
            ]
        );

        $departments = Department::orderBy('name')->get(['id', 'name', 'code']);
        $companies = Company::orderBy('company_name')->get(['id', 'company_name']);

        return view('department_billing_ledger.index', [
            'ledgerRows' => $ledgerRows,
            'perPage' => $perPage,
            'totalBilledEntries' => $totalBilledEntries,
            'activeCostCenters' => $activeCostCenters,
            'financialYearsCount' => $financialYearsCount,
            'lastImportDate' => $lastImportDate,
            'lastImportSub' => $lastImportSub,
            'distinctOptions' => $distinctOptions,
            'departments' => $departments,
            'companies' => $companies,
            'search' => trim((string) $request->query('search', '')),
            'selectedFinancialYear' => trim((string) $request->query('financial_year', '')),
            'selectedCostCenter' => $selectedCostCenter,
            'selectedDepartmentName' => trim((string) $request->query('department_name', '')),
            'selectedQuarter' => trim((string) $request->query('quarter', '')),
            'selectedVendor' => trim((string) $request->query('vendor', '')),
            'sortBy' => (string) $request->query('sort_by', ''),
            'sortDir' => strtolower((string) $request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc',
            'colFilters' => $request->query('col_filter', []),
        ]);
    }

    public function export(Request $request)
    {
        $allRows = $this->buildUnifiedLedgerRows();
        $filtered = $this->applyFiltersAndSort($allRows, $request);

        $headers = [
            'Years',
            'Quarter',
            'Cost Centre',
            'Department Name',
            'Head of Account',
            'Head Description',
            'Item Description',
            'Qty',
            'Rate',
            'Vendor Name',
            'Tax %',
        ];

        $rows = [];
        foreach ($filtered as $r) {
            $rows[] = [
                $r['financial_year'] ?: '-',
                $r['quarter'] ?: '-',
                $r['cost_center'] ?: '-',
                $r['short_name'] ?: '-',
                $r['head_of_account'] ?: '-',
                $r['head_description'] ?: '-',
                $r['description'] ?: '-',
                round((float) $r['quantity'], 2),
                round((float) $r['rate'], 2),
                $r['vendor_name'] ?: '-',
                $r['tax_info'] ?: 'No Tax',
            ];
        }

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Department Billing Ledger', [7]);

        return response()->download($tmpFile, 'Department_Billing_Ledger_' . date('Y-m-d') . '.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function sampleExcel()
    {
        $headers = [
            'Years',
            'Cost Center',
            'Short Name',
            'Head of Account',
            'Head Description',
            'Organization',
            'Quarter',
            'Description',
            'Qty',
            'Rate',
            'Vendor Name',
            'Tax %',
        ];

        $dept = Department::first();
        $comp = Company::first();
        $rows = [
            [
                '2026-2027',
                $dept?->code ?: 'FIN-01',
                $dept?->name ?: 'Finance & Admin',
                'A03901',
                'Stationery',
                $dept?->cost_center_description ?: ($dept?->name ?: 'Finance & Admin Division'),
                '1st Qtr',
                'Register (Large 300 Pages F/S)',
                2,
                283.00,
                $comp?->company_name ?: 'Al Madina Enterprises',
                '18% GST',
            ],
        ];

        $tmpFile = XlsxExporter::generate($headers, $rows, 'Ledger Sample');

        return response()->download($tmpFile, 'Department_Billing_Ledger_Sample.xlsx', [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function parseExcel(Request $request, DepartmentBillingLedgerImportService $importService)
    {
        $request->validate([
            'excel_file' => 'required|file|max:10240',
        ]);

        try {
            $parsed = $importService->parseUploadedSpreadsheet($request->file('excel_file'));
            return response()->json([
                'success' => true,
                'rows' => $parsed['rows'],
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => collect($e->errors())->flatten()->first() ?: 'Invalid Excel format.',
            ], 422);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to read file: ' . $e->getMessage(),
            ], 422);
        }
    }

    public function storeBulkImport(Request $request, DepartmentBillingLedgerImportService $importService)
    {
        $validated = $request->validate([
            'rows_json' => 'nullable|string',
            'paste_text' => 'nullable|string',
            'excel_file' => 'nullable|file|max:10240',
        ]);

        try {
            $rows = [];
            if (!empty($validated['rows_json'])) {
                $decoded = json_decode($validated['rows_json'], true);
                if (is_array($decoded)) {
                    $rows = $decoded;
                }
            } elseif ($request->hasFile('excel_file') && $request->file('excel_file')->isValid()) {
                $rows = $importService->parseUploadedSpreadsheet($request->file('excel_file'))['rows'];
            } elseif (!empty($validated['paste_text'])) {
                $rows = $importService->parseRawText($validated['paste_text'])['rows'];
            }

            $stats = $importService->storeBatch($rows);
            $msg = "Successfully imported {$stats['created']} billing ledger record(s).";
            if ($stats['skipped'] > 0) {
                $msg .= " ({$stats['skipped']} duplicate row(s) skipped.)";
            }

            return redirect()->route('department-billing-ledger.index')->with('success', $msg);
        } catch (ValidationException $e) {
            $firstErr = collect($e->errors())->flatten()->first() ?: 'Validation failed during bulk import.';
            return back()->with('error', $firstErr);
        } catch (\Throwable $e) {
            return back()->with('error', 'Bulk import failed: ' . $e->getMessage());
        }
    }

    public function updateEntry(Request $request, string $sourceType, int $sourceId)
    {
        $validated = $request->validate([
            'financial_year' => 'nullable|string|max:20',
            'cost_center' => 'nullable|string|max:50',
            'short_name' => 'nullable|string|max:150',
            'head_of_account' => 'nullable|string|max:100',
            'head_description' => 'nullable|string|max:255',
            'organization' => 'nullable|string|max:255',
            'quarter' => 'nullable|string|max:30',
            'description' => 'required|string|max:2000',
            'quantity' => 'required|numeric|min:0.01',
            'rate' => 'required|numeric|min:0',
            'vendor_name' => 'nullable|string|max:255',
            'tax_info' => 'nullable|string|max:100',
        ]);

        if ($sourceType === 'ledger_entry') {
            $entry = DepartmentBillingLedgerEntry::findOrFail($sourceId);
            $entry->update([
                'financial_year' => array_key_exists('financial_year', $validated) ? ($validated['financial_year'] ?: null) : $entry->financial_year,
                'cost_center' => array_key_exists('cost_center', $validated) ? ($validated['cost_center'] ?: null) : $entry->cost_center,
                'short_name' => array_key_exists('short_name', $validated) ? ($validated['short_name'] ?: null) : $entry->short_name,
                'head_of_account' => array_key_exists('head_of_account', $validated) ? ($validated['head_of_account'] ?: null) : $entry->head_of_account,
                'head_description' => array_key_exists('head_description', $validated) ? ($validated['head_description'] ?: null) : $entry->head_description,
                'organization' => array_key_exists('organization', $validated) ? ($validated['organization'] ?: null) : $entry->organization,
                'quarter' => array_key_exists('quarter', $validated) ? ($validated['quarter'] ?: null) : $entry->quarter,
                'description' => trim($validated['description']),
                'quantity' => round((float) $validated['quantity'], 2),
                'rate' => round((float) $validated['rate'], 2),
                'vendor_name' => array_key_exists('vendor_name', $validated) ? ($validated['vendor_name'] ?: null) : $entry->vendor_name,
                'tax_info' => array_key_exists('tax_info', $validated) ? ($validated['tax_info'] ?: null) : $entry->tax_info,
            ]);

            ActivityLog::record(
                action: 'updated',
                module: 'Billing Ledger',
                description: "Updated ledger entry [{$entry->description}].",
                subject: $entry
            );

            return back()->with('success', 'Ledger record updated successfully!');
        }

        if ($sourceType === 'bill_item') {
            DB::transaction(function () use ($sourceId, $validated) {
                $item = BillItem::with('bill')->findOrFail($sourceId);
                $qty = round((float) $validated['quantity'], 2);
                $rate = round((float) $validated['rate'], 2);
                $item->update([
                    'item_name' => trim($validated['description']),
                    'quantity' => $qty,
                    'unit_price' => $rate,
                    'total_price' => round($qty * $rate, 2),
                ]);

                if ($item->bill) {
                    $gross = (float) $item->bill->items()->sum('total_price');
                    $gstRate = (float) ($item->bill->gst_rate ?? 0);
                    $gstAmt = round($gross * ($gstRate / 100), 2);
                    $net = max(0, $gross + $gstAmt - (float) ($item->bill->tax_deduction ?? 0));
                    $item->bill->update([
                        'gross_amount' => $gross,
                        'gst_amount' => $gstAmt,
                        'net_amount' => $net,
                    ]);
                }
            });

            return back()->with('success', 'Bill ledger item updated successfully!');
        }

        abort(404);
    }

    public function destroyEntry(string $sourceType, int $sourceId)
    {
        if ($sourceType === 'ledger_entry') {
            $entry = DepartmentBillingLedgerEntry::findOrFail($sourceId);
            $desc = $entry->description;
            $entry->delete();

            ActivityLog::record(
                action: 'deleted',
                module: 'Billing Ledger',
                description: "Removed ledger entry [{$desc}].",
                properties: ['description' => $desc]
            );

            return back()->with('success', "Ledger entry '{$desc}' deleted successfully.");
        }

        if ($sourceType === 'bill_item') {
            $item = BillItem::with('bill')->findOrFail($sourceId);
            $desc = $item->item_name;
            DB::transaction(function () use ($item) {
                $bill = $item->bill;
                $item->delete();
                if ($bill) {
                    $gross = (float) $bill->items()->sum('total_price');
                    $gstRate = (float) ($bill->gst_rate ?? 0);
                    $gstAmt = round($gross * ($gstRate / 100), 2);
                    $net = max(0, $gross + $gstAmt - (float) ($bill->tax_deduction ?? 0));
                    $bill->update([
                        'gross_amount' => $gross,
                        'gst_amount' => $gstAmt,
                        'net_amount' => $net,
                    ]);
                }
            });

            return back()->with('success', "Billing item '{$desc}' removed.");
        }

        abort(404);
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'selected_rows' => 'required|array|min:1',
            'selected_rows.*' => 'required|string|max:80',
        ]);

        $deletedCount = 0;

        DB::transaction(function () use ($validated, &$deletedCount) {
            $touchedBills = [];

            foreach ($validated['selected_rows'] as $token) {
                $parts = explode(':', trim((string) $token), 2);
                if (count($parts) !== 2) {
                    continue;
                }
                [$type, $rawId] = $parts;
                $id = (int) $rawId;
                if ($id <= 0) {
                    continue;
                }

                if ($type === 'ledger_entry') {
                    if ($entry = DepartmentBillingLedgerEntry::find($id)) {
                        $entry->delete();
                        $deletedCount++;
                    }
                } elseif ($type === 'bill_item') {
                    if ($item = BillItem::with('bill')->find($id)) {
                        if ($item->bill) {
                            $touchedBills[$item->bill->id] = $item->bill;
                        }
                        $item->delete();
                        $deletedCount++;
                    }
                }
            }

            foreach ($touchedBills as $bill) {
                $gross = (float) $bill->items()->sum('total_price');
                $gstRate = (float) ($bill->gst_rate ?? 0);
                $gstAmt = round($gross * ($gstRate / 100), 2);
                $net = max(0, $gross + $gstAmt - (float) ($bill->tax_deduction ?? 0));
                $bill->update([
                    'gross_amount' => $gross,
                    'gst_amount' => $gstAmt,
                    'net_amount' => $net,
                ]);
            }
        });

        if ($deletedCount > 0) {
            ActivityLog::record(
                action: 'bulk_deleted',
                module: 'Billing Ledger',
                description: "Bulk deleted {$deletedCount} Department Billing Ledger row(s).",
                properties: ['deleted_count' => $deletedCount]
            );
        }

        return back()->with('success', "Deleted {$deletedCount} selected billing ledger record(s).");
    }

    private function buildUnifiedLedgerRows(): Collection
    {
        $resolver = app(CompanyTemplateResolver::class);
        $rows = collect();

        $entries = DepartmentBillingLedgerEntry::with(['department', 'company'])
            ->latest('id')
            ->get();

        foreach ($entries as $entry) {
            $year = DepartmentBudgetHeadQuarter::stripFyPrefix((string) ($entry->financial_year ?: ''));
            $rows->push([
                'uid' => 'ledger_' . $entry->id,
                'source_type' => 'ledger_entry',
                'source_id' => $entry->id,
                'bill_id' => null,
                'financial_year' => $year ?: '-',
                'cost_center' => $entry->cost_center ?: ($entry->department?->code ?: '-'),
                'short_name' => $entry->short_name ?: ($entry->department?->name ?: '-'),
                'head_of_account' => $entry->head_of_account ?: '-',
                'head_description' => $entry->head_description ?: '-',
                'organization' => $entry->organization ?: ($entry->department?->cost_center_description ?: ($entry->department?->name ?: '-')),
                'quarter' => $entry->quarter ?: '-',
                'description' => (string) $entry->description,
                'quantity' => (float) $entry->quantity,
                'rate' => (float) $entry->rate,
                'vendor_name' => $entry->vendor_name ?: ($entry->company?->company_name ?: '-'),
                'tax_info' => $entry->tax_info ?: '-',
                'sort_ts' => $entry->created_at?->timestamp ?? 0,
            ]);
        }

        $billItems = BillItem::with(['bill.department', 'bill.company', 'bill.budgetHead', 'bill.vendor'])
            ->latest('id')
            ->get();

        foreach ($billItems as $item) {
            $bill = $item->bill;
            if (!$bill) {
                continue;
            }

            $fy = '';
            if ($bill->budgetHead && !empty($bill->budgetHead->year)) {
                $fy = DepartmentBudgetHeadQuarter::stripFyPrefix((string) $bill->budgetHead->year);
            } elseif ($bill->invoice_date) {
                $dt = Carbon::parse($bill->invoice_date);
                $startY = $dt->month >= 7 ? $dt->year : ($dt->year - 1);
                $fy = $startY . '-' . ($startY + 1);
            }

            $taxCfg = $resolver->resolveTaxConfiguration($bill);

            $rows->push([
                'uid' => 'bill_item_' . $item->id,
                'source_type' => 'bill_item',
                'source_id' => $item->id,
                'bill_id' => $bill->id,
                'financial_year' => $fy ?: '-',
                'cost_center' => $bill->cost_center ?: ($bill->department?->code ?: '-'),
                'short_name' => $bill->department?->name ?: '-',
                'head_of_account' => $bill->head_code ?: ($bill->budgetHead?->head_code ?: '-'),
                'head_description' => $bill->head_description ?: ($bill->head_of_account ?: ($bill->budgetHead?->head_name ?: '-')),
                'organization' => $bill->department?->cost_center_description ?: ($bill->department?->name ?: '-'),
                'quarter' => $bill->quarter ?: ($bill->invoice_date ? Bill::determineQuarter($bill->invoice_date) : '-'),
                'description' => (string) $item->item_name,
                'quantity' => (float) $item->quantity,
                'rate' => (float) $item->unit_price,
                'vendor_name' => $bill->company?->company_name ?: ($bill->vendor?->name ?: ($bill->vendor_number ?: '-')),
                'tax_info' => $taxCfg['short_label'] ?? '-',
                'sort_ts' => $item->created_at?->timestamp ?? 0,
            ]);
        }

        return $rows;
    }

    private function applyFiltersAndSort(Collection $rows, Request $request): Collection
    {
        $search = mb_strtolower(trim((string) $request->query('search', '')));
        $financialYear = trim((string) $request->query('financial_year', ''));
        $costCenter = trim((string) $request->query('cost_center', ''));
        $departmentName = trim((string) $request->query('department_name', ''));
        $quarter = trim((string) $request->query('quarter', ''));
        $vendor = trim((string) $request->query('vendor', ''));
        $colFilters = $request->query('col_filter', []);

        $filtered = $rows->filter(function (array $row) use ($search, $financialYear, $costCenter, $departmentName, $quarter, $vendor, $colFilters) {
            if ($search !== '') {
                $haystack = mb_strtolower(implode(' ', [
                    $row['financial_year'],
                    $row['cost_center'],
                    $row['short_name'],
                    $row['head_of_account'],
                    $row['head_description'],
                    $row['organization'],
                    $row['quarter'],
                    $row['description'],
                    $row['vendor_name'],
                    $row['tax_info'],
                ]));
                if (!str_contains($haystack, $search)) {
                    return false;
                }
            }

            if ($financialYear !== '' && $row['financial_year'] !== $financialYear) {
                return false;
            }
            if ($costCenter !== '' && $row['cost_center'] !== $costCenter) {
                return false;
            }
            if ($departmentName !== '' && $row['short_name'] !== $departmentName) {
                return false;
            }
            if ($quarter !== '' && $row['quarter'] !== $quarter) {
                return false;
            }
            if ($vendor !== '' && $row['vendor_name'] !== $vendor) {
                return false;
            }

            if (is_array($colFilters)) {
                foreach ($colFilters as $field => $allowedValues) {
                    if (!is_array($allowedValues) || count($allowedValues) === 0) {
                        continue;
                    }
                    $val = (string) ($row[$field] ?? '');
                    if (!in_array($val, $allowedValues, true)) {
                        return false;
                    }
                }
            }

            return true;
        });

        $sortBy = (string) $request->query('sort_by', '');
        $sortDir = strtolower((string) $request->query('sort_dir', 'asc')) === 'desc' ? 'desc' : 'asc';

        if ($sortBy !== '') {
            $filtered = $filtered->sort(function ($a, $b) use ($sortBy, $sortDir) {
                $valA = $a[$sortBy] ?? '';
                $valB = $b[$sortBy] ?? '';
                if (is_numeric($valA) && is_numeric($valB)) {
                    $cmp = (float) $valA <=> (float) $valB;
                } else {
                    $cmp = strcasecmp((string) $valA, (string) $valB);
                }
                return $sortDir === 'desc' ? -$cmp : $cmp;
            });
        } else {
            $filtered = $filtered->sortByDesc('sort_ts');
        }

        return $filtered->values();
    }
}
