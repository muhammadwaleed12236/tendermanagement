<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BillSerialNumber;
use App\Models\Company;
use App\Services\CompanyTemplateResolver;
use App\Services\XlsxExporter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BillSerialNumberController extends Controller
{
    public function index(Request $request)
    {
        $companyId = $request->query('company_id');
        $billFrom = trim((string) $request->query('bill_from', ''));
        $billTo = trim((string) $request->query('bill_to', ''));
        $status = trim((string) $request->query('status', 'all'));
        $perPage = (int) $request->query('per_page', 10);
        if (!in_array($perPage, [10, 25, 50, 100], true)) {
            $perPage = 10;
        }

        $query = $this->buildFilteredQuery($companyId, $billFrom, $billTo, $status);

        $records = $query->paginate($perPage)->withQueryString();

        $companies = Company::orderByDesc('is_default')->orderBy('company_name')->get();
        $totalCompanies = $companies->count();

        // System-wide summary counts (Frozen = Used, Available = Free)
        $totalRecords = BillSerialNumber::count();
        $frozenCount = BillSerialNumber::frozen()->count();
        $usedCount = $frozenCount;
        $availableCount = BillSerialNumber::free()->count();

        // Initial company stats for Screen 1 (Import / Preview modal)
        $defaultCompany = $companies->first();
        $selectedModalCompanyId = $companyId ? (int) $companyId : ($defaultCompany?->id ?? 0);
        $modalCompTotal = $selectedModalCompanyId
            ? BillSerialNumber::where('company_id', $selectedModalCompanyId)->count()
            : 0;
        $modalCompUsed = $selectedModalCompanyId
            ? BillSerialNumber::where('company_id', $selectedModalCompanyId)->frozen()->count()
            : 0;
        $modalCompAvail = $selectedModalCompanyId
            ? BillSerialNumber::where('company_id', $selectedModalCompanyId)->free()->count()
            : 0;

        $templateResolver = app(CompanyTemplateResolver::class);
        $billOnlyCompanyIds = $companies
            ->filter(fn ($comp) => $templateResolver->isAlMehranGasoline($comp))
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();

        return view('bill_serials.index', compact(
            'records',
            'companies',
            'companyId',
            'billFrom',
            'billTo',
            'status',
            'perPage',
            'totalCompanies',
            'totalRecords',
            'frozenCount',
            'usedCount',
            'availableCount',
            'selectedModalCompanyId',
            'modalCompTotal',
            'modalCompUsed',
            'modalCompAvail',
            'billOnlyCompanyIds'
        ));
    }

    public function companyStats(Request $request)
    {
        $companyId = (int) $request->query('company_id', 0);
        $total = $companyId ? BillSerialNumber::where('company_id', $companyId)->count() : 0;
        $available = $companyId ? BillSerialNumber::where('company_id', $companyId)->free()->count() : 0;
        $used = $companyId ? BillSerialNumber::where('company_id', $companyId)->frozen()->count() : 0;

        return response()->json([
            'total' => $total,
            'available' => $available,
            'used' => $used,
            'total_companies' => Company::count(),
        ]);
    }

    public function parse(Request $request)
    {
        $rawText = (string) $request->input('raw_text', '');
        $company = $request->filled('company_id')
            ? Company::find((int) $request->input('company_id'))
            : null;

        $parsed = $this->parseAndValidateLines($rawText, $company);

        return response()->json($parsed);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'raw_text' => ['required', 'string'],
        ]);

        $company = Company::findOrFail($validated['company_id']);
        $parsed = $this->parseAndValidateLines($validated['raw_text'], $company);

        if (($parsed['schema_errors'] ?? 0) > 0) {
            $firstSchemaErr = collect($parsed['rows'] ?? [])->first(fn ($r) => !empty($r['schema_error']));
            $errText = $firstSchemaErr['reason'] ?? 'Invalid column layout pasted for this company.';
            return back()
                ->withInput()
                ->with('error', "Import blocked due to column mismatch: {$errText}");
        }

        $validRows = array_values(array_filter($parsed['rows'], fn ($r) => $r['status'] === 'free'));

        if (empty($validRows)) {
            $firstDupReason = collect($parsed['rows'] ?? [])->pluck('reason')->filter()->first();
            $hint = $firstDupReason ? " ({$firstDupReason})" : '';
            return back()
                ->withInput()
                ->with('error', "No valid free Bill & Serial Number entries found to save. All rows were blocked as already used/deleted or duplicate.{$hint}");
        }

        $insertedCount = 0;
        $skippedCount = count($parsed['rows']) - count($validRows);

        $this->persistValidatedRows($company, $validRows, $insertedCount, $skippedCount);

        $label = !empty($parsed['bill_only']) ? 'Bill Number(s)' : 'Bill & Serial Number pair(s)';

        ActivityLog::record(
            action: 'imported',
            module: 'Invoice Numbers',
            description: "Imported {$insertedCount} {$label} for [{$company->company_name}]" . ($skippedCount > 0 ? " ({$skippedCount} duplicates/used skipped)." : '.'),
            subject: $company,
            properties: [
                'company_id' => $company->id,
                'inserted' => $insertedCount,
                'skipped' => $skippedCount,
            ]
        );

        $msg = "Successfully saved {$insertedCount} {$label} for {$company->company_name}.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} duplicate/used row(s) blocked automatically.)";
        }

        return redirect()->route('bill-serials.index')->with('success', $msg);
    }

    public function storeSingle(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'bill_no' => ['required', 'string', 'max:60'],
            'serial_no' => ['nullable', 'string', 'max:60'],
        ], [
            'company_id.required' => 'Please select a company.',
            'bill_no.required' => 'Please enter a Bill No.',
        ]);

        $company = Company::findOrFail($validated['company_id']);
        $billOnly = app(CompanyTemplateResolver::class)->isAlMehranGasoline($company);
        $billNo = trim((string) $validated['bill_no']);
        $serialNo = trim((string) ($validated['serial_no'] ?? ''));

        if (!$billOnly && $serialNo === '') {
            return back()->withInput()->with('error', "Serial No. is required for {$company->company_name}.");
        }

        $rawLine = $billOnly ? $billNo : ($billNo . "\t" . $serialNo);
        $parsed = $this->parseAndValidateLines($rawLine, $company);

        if (($parsed['schema_errors'] ?? 0) > 0 || empty($parsed['rows'])) {
            $firstErr = collect($parsed['rows'] ?? [])->pluck('reason')->filter()->first()
                ?: 'Invalid Bill or Serial Number format.';
            return back()->withInput()->with('error', $firstErr);
        }

        $validRows = array_values(array_filter($parsed['rows'], fn ($r) => $r['status'] === 'free'));
        if (empty($validRows)) {
            $dupReason = collect($parsed['rows'] ?? [])->pluck('reason')->filter()->first()
                ?: 'This Bill or Serial Number is already used or locked.';
            return back()->withInput()->with('error', $dupReason);
        }

        $insertedCount = 0;
        $skippedCount = 0;
        $this->persistValidatedRows($company, $validRows, $insertedCount, $skippedCount);

        if ($insertedCount <= 0) {
            return back()->withInput()->with('error', 'Could not save number because it already exists or is locked in the system.');
        }

        $descDetail = $billOnly ? "Bill #{$billNo}" : "Bill #{$billNo} / Serial #{$serialNo}";
        ActivityLog::record(
            action: 'created',
            module: 'Invoice Numbers',
            description: "Added single {$descDetail} for [{$company->company_name}].",
            subject: $company,
            properties: [
                'company_id' => $company->id,
                'bill_no' => $billNo,
                'serial_no' => $billOnly ? null : $serialNo,
            ]
        );

        return redirect()
            ->route('bill-serials.index', ['company_id' => $company->id])
            ->with('success', "Successfully added {$descDetail} for {$company->company_name}.");
    }

    private function persistValidatedRows(Company $company, array $validRows, int &$insertedCount, int &$skippedCount): void
    {
        DB::transaction(function () use ($validRows, $company, &$insertedCount, &$skippedCount) {
            foreach ($validRows as $row) {
                $exists = BillSerialNumber::withTrashed()
                    ->where(function ($q) use ($row) {
                        $q->where('bill_no', $row['bill_no']);
                        if (!empty($row['serial_no'])) {
                            $q->orWhere('serial_no', $row['serial_no']);
                        }
                    })
                    ->lockForUpdate()
                    ->exists();

                $billUsedInBills = Bill::where('bill_number', $row['bill_no'])->exists();

                if ($exists || $billUsedInBills) {
                    $skippedCount++;
                    continue;
                }

                BillSerialNumber::create([
                    'company_id' => $company->id,
                    'bill_no' => $row['bill_no'],
                    'serial_no' => $row['serial_no'] !== '' ? $row['serial_no'] : null,
                    'status' => 'free',
                    'remarks' => 'Available',
                    'created_by' => Auth::id(),
                ]);
                $insertedCount++;
            }
        });
    }

    public function export(Request $request)
    {
        $companyId = $request->query('company_id');
        $billFrom = trim((string) $request->query('bill_from', ''));
        $billTo = trim((string) $request->query('bill_to', ''));
        $status = trim((string) $request->query('status', 'all'));

        $rows = $this->buildFilteredQuery($companyId, $billFrom, $billTo, $status)->get();

        $headers = ['#', 'Company', 'Bill No.', 'Serial No.', 'Status', 'Freeze Date', 'Used In Bill', 'Remarks'];
        $data = [];
        foreach ($rows as $idx => $rec) {
            $data[] = [
                $idx + 1,
                $rec->company?->company_name ?? '-',
                $rec->bill_no,
                $rec->serial_no ?: '-',
                ucfirst($rec->status),
                $rec->freeze_date ? $rec->freeze_date->format('d-m-Y h:i A') : '-',
                $rec->used_in_bill ?: '-',
                $rec->remarks ?: ($rec->status === 'frozen' ? 'Auto Locked' : 'Available'),
            ];
        }

        $tmpFile = XlsxExporter::generate($headers, $data, 'Bill & Serial Numbers');
        $filename = 'bill-serial-numbers-' . now()->format('Y-m-d-His') . '.xlsx';

        return response()->download($tmpFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    public function destroy(BillSerialNumber $billSerialNumber)
    {
        $billNo = $billSerialNumber->bill_no;
        $serialNo = $billSerialNumber->serial_no;
        $linkedBillExists = Bill::where('bill_number', $billNo)->exists();

        // Soft-delete so entry disappears from UI registry while backend retains permanent duplicate/reuse lock; Bills are never deleted.
        $billSerialNumber->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Invoice Numbers',
            description: "Removed serial registry entry Bill No. [{$billNo}]" . ($serialNo ? " / Serial No. [{$serialNo}]" : '') . " (retained in backend lock)." . ($linkedBillExists ? " Existing Bill #{$billNo} preserved." : ''),
            properties: ['bill_no' => $billNo, 'serial_no' => $serialNo, 'bill_preserved' => $linkedBillExists]
        );

        $serialLabel = $serialNo ? " / Serial No. {$serialNo}" : '';
        $msg = "Removed Bill No. {$billNo}{$serialLabel} from list (locked in backend against re-upload).";
        if ($linkedBillExists) {
            $msg .= " Associated Bill #{$billNo} remains preserved and unaffected.";
        }

        return back()->with('success', $msg);
    }

    public function bulkDestroy(Request $request)
    {
        $ids = collect((array) $request->input('ids', []))
            ->map(fn ($id) => (int) $id)
            ->filter(fn ($id) => $id > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one Bill / Serial Number record to delete.');
        }

        $records = BillSerialNumber::whereIn('id', $ids)->get();
        if ($records->isEmpty()) {
            return back()->with('error', 'No matching active records found to delete.');
        }

        $deletedBills = [];
        DB::transaction(function () use ($records, &$deletedBills) {
            foreach ($records as $rec) {
                $deletedBills[] = $rec->bill_no;
                $rec->delete();
            }
        });

        $count = count($deletedBills);
        $sampleList = implode(', ', array_slice($deletedBills, 0, 5)) . ($count > 5 ? ', ...' : '');

        ActivityLog::record(
            action: 'bulk_deleted',
            module: 'Invoice Numbers',
            description: "Bulk removed {$count} Bill/Serial registry entry(ies) [{$sampleList}] from list (retained in backend lock).",
            properties: ['count' => $count, 'bill_nos' => $deletedBills]
        );

        return back()->with('success', "Removed {$count} selected Bill/Serial record(s) from list. They remain locked in backend against re-upload, and associated Bills remain untouched.");
    }

    private function buildFilteredQuery($companyId, string $billFrom, string $billTo, string $status)
    {
        $query = BillSerialNumber::with('company')->orderByDesc('id');

        if (!empty($companyId)) {
            $query->where('company_id', (int) $companyId);
        }

        if (in_array($status, ['free', 'frozen'], true)) {
            $query->where('status', $status);
        }

        $castType = DB::connection()->getDriverName() === 'sqlite' ? 'INTEGER' : 'UNSIGNED';

        if ($billFrom !== '' && $billTo !== '') {
            if (is_numeric($billFrom) && is_numeric($billTo)) {
                $min = (int) min((int) $billFrom, (int) $billTo);
                $max = (int) max((int) $billFrom, (int) $billTo);
                $query->whereRaw("CAST(bill_no AS {$castType}) BETWEEN ? AND ?", [$min, $max]);
            } else {
                $query->whereBetween('bill_no', [$billFrom, $billTo]);
            }
        } elseif ($billFrom !== '') {
            if (is_numeric($billFrom)) {
                $query->whereRaw("CAST(bill_no AS {$castType}) >= ?", [(int) $billFrom]);
            } else {
                $query->where('bill_no', '>=', $billFrom);
            }
        } elseif ($billTo !== '') {
            if (is_numeric($billTo)) {
                $query->whereRaw("CAST(bill_no AS {$castType}) <= ?", [(int) $billTo]);
            } else {
                $query->where('bill_no', '<=', $billTo);
            }
        }

        return $query;
    }

    /**
     * Parse pasted lines (Tab, Backslash, Comma, or Whitespace separated)
     * and flag schema mismatches & duplicates against both current batch and existing/soft-deleted DB records.
     */
    private function parseAndValidateLines(string $rawText, ?Company $company = null): array
    {
        $billOnly = $company ? app(CompanyTemplateResolver::class)->isAlMehranGasoline($company) : false;
        $lines = preg_split("/\r\n|\n|\r/", $rawText) ?: [];
        $candidates = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }

            // Skip obvious header rows before strict column count checks
            $normalizedHeader = preg_replace('/[^a-z0-9]+/', '', strtolower($trimmed));
            if (in_array($normalizedHeader, ['bill', 'billno', 'billnoserialno', 'billnumber', 'billnumberserialnumber', 'srnobillnoserialno'], true)) {
                continue;
            }

            // Split by tab, backslash, comma, semicolon, or 1+ whitespace
            $parts = preg_split('/[\t\\\\,;]+|\s+/', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
            $partCount = is_array($parts) ? count($parts) : 0;

            if ($partCount > 0) {
                $firstLower = strtolower(trim($parts[0]));
                if (in_array($firstLower, ['bill', 'bill_no', 'billno', 'bill#', '#'], true)) {
                    continue;
                }
            }

            if ($billOnly) {
                if ($partCount !== 1) {
                    $candidates[] = [
                        'bill_no' => $parts[0] ?? $trimmed,
                        'serial_no' => $parts[1] ?? '',
                        'format_error' => "Column mismatch: Al-Mehran Gasoline accepts strictly 1 column (Bill No. only). Found {$partCount} columns.",
                        'schema_error' => true,
                    ];
                    continue;
                }

                $candidates[] = [
                    'bill_no' => trim($parts[0]),
                    'serial_no' => '',
                    'format_error' => null,
                    'schema_error' => false,
                ];
                continue;
            }

            if ($partCount !== 2) {
                $candidates[] = [
                    'bill_no' => $parts[0] ?? $trimmed,
                    'serial_no' => $parts[1] ?? '',
                    'format_error' => $partCount < 2
                        ? 'Column mismatch: Requires both Bill No. and Serial No. (2 columns).'
                        : "Column mismatch: Expected strictly 2 columns (Bill No. and Serial No.), found {$partCount} columns.",
                    'schema_error' => true,
                ];
                continue;
            }

            $candidates[] = [
                'bill_no' => trim($parts[0]),
                'serial_no' => trim($parts[1]),
                'format_error' => null,
                'schema_error' => false,
            ];
        }

        $allBills = array_filter(array_column($candidates, 'bill_no'));
        $allSerials = array_filter(array_column($candidates, 'serial_no'));

        $existingBillRecords = !empty($allBills)
            ? BillSerialNumber::withTrashed()->whereIn('bill_no', $allBills)->get()->keyBy('bill_no')
            : collect();
        $existingUsedBills = !empty($allBills)
            ? Bill::whereIn('bill_number', $allBills)->pluck('bill_number')->flip()->all()
            : [];
        $existingSerialRecords = !empty($allSerials)
            ? BillSerialNumber::withTrashed()->whereIn('serial_no', $allSerials)->get()->keyBy('serial_no')
            : collect();

        $seenBills = [];
        $seenSerials = [];
        $rows = [];
        $validCount = 0;
        $dupCount = 0;
        $schemaErrorCount = 0;

        foreach ($candidates as $i => $item) {
            $b = $item['bill_no'];
            $s = $item['serial_no'];
            $reason = null;
            $isSchemaErr = !empty($item['schema_error']);

            if ($item['format_error'] !== null) {
                $reason = $item['format_error'];
                if ($isSchemaErr) {
                    $schemaErrorCount++;
                }
            } elseif ($b === '' || (!$billOnly && $s === '')) {
                $reason = $billOnly ? 'Missing Bill No.' : 'Missing Bill No. or Serial No.';
            } elseif (!preg_match('/^[A-Za-z0-9\-\/]+$/', $b) || ($s !== '' && !preg_match('/^[A-Za-z0-9\-\/]+$/', $s))) {
                $reason = 'Invalid characters in number.';
            } elseif ($bRec = $existingBillRecords->get($b)) {
                $reason = $bRec->trashed()
                    ? 'Bill No. already used / previously deleted (locked in backend).'
                    : "Bill No. already exists in system ({$bRec->status}).";
            } elseif (isset($existingUsedBills[$b])) {
                $reason = 'Bill No. already used in an existing Bill.';
            } elseif ($s !== '' && ($sRec = $existingSerialRecords->get($s))) {
                $reason = $sRec->trashed()
                    ? 'Serial No. already used / previously deleted (locked in backend).'
                    : "Serial No. already exists in system ({$sRec->status}).";
            } elseif (isset($seenBills[$b]) || ($s !== '' && isset($seenSerials[$s]))) {
                $reason = 'Duplicate within pasted rows.';
            }

            if ($reason !== null) {
                $status = 'duplicate';
                $dupCount++;
            } else {
                $status = 'free';
                $validCount++;
                $seenBills[$b] = true;
                if ($s !== '') {
                    $seenSerials[$s] = true;
                }
            }

            $rows[] = [
                'row_no' => $i + 1,
                'bill_no' => $b,
                'serial_no' => $s,
                'status' => $status,
                'schema_error' => $isSchemaErr,
                'reason' => $reason ?: 'Ready to import',
            ];
        }

        return [
            'rows' => $rows,
            'total' => count($rows),
            'valid' => $validCount,
            'duplicates' => $dupCount,
            'schema_errors' => $schemaErrorCount,
            'bill_only' => $billOnly,
        ];
    }
}
