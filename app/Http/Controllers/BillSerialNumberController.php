<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\BillSerialNumber;
use App\Models\Company;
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
            'modalCompAvail'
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
        $parsed = $this->parseAndValidateLines($rawText);

        return response()->json($parsed);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_id' => ['required', 'exists:companies,id'],
            'raw_text' => ['required', 'string'],
        ]);

        $company = Company::findOrFail($validated['company_id']);
        $parsed = $this->parseAndValidateLines($validated['raw_text']);
        $validRows = array_values(array_filter($parsed['rows'], fn ($r) => $r['status'] === 'free'));

        if (empty($validRows)) {
            return back()
                ->withInput()
                ->with('error', 'No valid free Bill & Serial Number pairs found to save. All rows were invalid or duplicate.');
        }

        $insertedCount = 0;
        $skippedCount = count($parsed['rows']) - count($validRows);

        DB::transaction(function () use ($validRows, $company, &$insertedCount, &$skippedCount) {
            foreach ($validRows as $row) {
                $exists = BillSerialNumber::where('bill_no', $row['bill_no'])
                    ->orWhere('serial_no', $row['serial_no'])
                    ->lockForUpdate()
                    ->exists();

                if ($exists) {
                    $skippedCount++;
                    continue;
                }

                BillSerialNumber::create([
                    'company_id' => $company->id,
                    'bill_no' => $row['bill_no'],
                    'serial_no' => $row['serial_no'],
                    'status' => 'free',
                    'remarks' => 'Available',
                    'created_by' => Auth::id(),
                ]);
                $insertedCount++;
            }
        });

        ActivityLog::record(
            action: 'imported',
            module: 'Invoice Numbers',
            description: "Imported {$insertedCount} Bill & Serial Number pair(s) for [{$company->company_name}]" . ($skippedCount > 0 ? " ({$skippedCount} duplicates skipped)." : '.'),
            subject: $company,
            properties: [
                'company_id' => $company->id,
                'inserted' => $insertedCount,
                'skipped' => $skippedCount,
            ]
        );

        $msg = "Successfully saved {$insertedCount} Bill & Serial Number pair(s) for {$company->company_name}.";
        if ($skippedCount > 0) {
            $msg .= " ({$skippedCount} duplicate/invalid row(s) blocked automatically.)";
        }

        return redirect()->route('bill-serials.index')->with('success', $msg);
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
                $rec->serial_no,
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
        if ($billSerialNumber->status === 'frozen' && !Auth::user()->isAdmin()) {
            return back()->with('error', 'Frozen Bill/Serial numbers are permanently locked and cannot be deleted.');
        }

        $billNo = $billSerialNumber->bill_no;
        $serialNo = $billSerialNumber->serial_no;
        $linkedBillExists = Bill::where('bill_number', $billNo)->exists();

        // Remove ONLY the serial registry record; associated bills in the bills table must never be deleted.
        $billSerialNumber->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'Invoice Numbers',
            description: "Removed serial registry entry Bill No. [{$billNo}] / Serial No. [{$serialNo}]." . ($linkedBillExists ? " Existing Bill #{$billNo} preserved." : ''),
            properties: ['bill_no' => $billNo, 'serial_no' => $serialNo, 'bill_preserved' => $linkedBillExists]
        );

        $msg = "Removed Bill No. {$billNo} / Serial No. {$serialNo} from registry.";
        if ($linkedBillExists) {
            $msg .= " Associated Bill #{$billNo} remains preserved and unaffected.";
        }

        return back()->with('success', $msg);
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
     * and flag duplicates against both current batch and existing DB.
     */
    private function parseAndValidateLines(string $rawText): array
    {
        $lines = preg_split("/\r\n|\n|\r/", $rawText) ?: [];
        $candidates = [];

        foreach ($lines as $line) {
            $trimmed = trim($line);
            if ($trimmed === '') {
                continue;
            }
            // Split by tab, backslash, comma, semicolon, or 1+ whitespace
            $parts = preg_split('/[\t\\\\,;]+|\s+/', $trimmed, -1, PREG_SPLIT_NO_EMPTY);
            if (!$parts || count($parts) < 2) {
                $candidates[] = [
                    'bill_no' => $parts[0] ?? $trimmed,
                    'serial_no' => $parts[1] ?? '',
                    'format_error' => 'Requires both Bill No. and Serial No.',
                ];
                continue;
            }

            // Skip obvious header row
            $firstLower = strtolower(trim($parts[0]));
            if (in_array($firstLower, ['bill', 'bill_no', 'billno', 'bill#', '#'], true)) {
                continue;
            }

            $candidates[] = [
                'bill_no' => trim($parts[0]),
                'serial_no' => trim($parts[1]),
                'format_error' => null,
            ];
        }

        $allBills = array_filter(array_column($candidates, 'bill_no'));
        $allSerials = array_filter(array_column($candidates, 'serial_no'));

        $existingBillNos = !empty($allBills)
            ? BillSerialNumber::whereIn('bill_no', $allBills)->pluck('bill_no')->flip()->all()
            : [];
        $existingUsedBills = !empty($allBills)
            ? Bill::whereIn('bill_number', $allBills)->pluck('bill_number')->flip()->all()
            : [];
        $existingSerialNos = !empty($allSerials)
            ? BillSerialNumber::whereIn('serial_no', $allSerials)->pluck('serial_no')->flip()->all()
            : [];

        $seenBills = [];
        $seenSerials = [];
        $rows = [];
        $validCount = 0;
        $dupCount = 0;

        foreach ($candidates as $i => $item) {
            $b = $item['bill_no'];
            $s = $item['serial_no'];
            $reason = null;

            if ($item['format_error'] !== null) {
                $reason = $item['format_error'];
            } elseif ($b === '' || $s === '') {
                $reason = 'Missing Bill No. or Serial No.';
            } elseif (!preg_match('/^[A-Za-z0-9\-\/]+$/', $b) || !preg_match('/^[A-Za-z0-9\-\/]+$/', $s)) {
                $reason = 'Invalid characters in number.';
            } elseif (isset($existingBillNos[$b]) || isset($existingUsedBills[$b])) {
                $reason = 'Bill No. already exists in system.';
            } elseif (isset($existingSerialNos[$s])) {
                $reason = 'Serial No. already exists in system.';
            } elseif (isset($seenBills[$b]) || isset($seenSerials[$s])) {
                $reason = 'Duplicate within pasted rows.';
            }

            if ($reason !== null) {
                $status = 'duplicate';
                $dupCount++;
            } else {
                $status = 'free';
                $validCount++;
                $seenBills[$b] = true;
                $seenSerials[$s] = true;
            }

            $rows[] = [
                'row_no' => $i + 1,
                'bill_no' => $b,
                'serial_no' => $s,
                'status' => $status,
                'reason' => $reason ?: 'Ready to import',
            ];
        }

        return [
            'rows' => $rows,
            'total' => count($rows),
            'valid' => $validCount,
            'duplicates' => $dupCount,
        ];
    }
}
