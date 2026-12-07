<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\FuelRate;
use App\Services\XlsxExporter;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use ZipArchive;

class FuelRateController extends Controller
{
    public function index(Request $request)
    {
        $month = $request->query('month', '');
        $year = $request->query('year', '2026');
        $search = trim((string) $request->query('search', ''));

        $query = FuelRate::query()->orderBy('rate_date');

        if ($year !== '') {
            $query->whereYear('rate_date', (int) $year);
        }
        if ($month !== '') {
            $query->whereMonth('rate_date', (int) $month);
        }
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('rate_date', 'like', "%{$search}%")
                    ->orWhere('remarks', 'like', "%{$search}%");
            });
        }

        $rates = $query->paginate(31)->withQueryString();
        $totalDays = FuelRate::count();
        $latestRate = FuelRate::whereNotNull('premier_rate')->orderByDesc('rate_date')->first();
        $holidayCount = FuelRate::where('is_holiday', true)->count();

        $previewRows = session('fuel_rate_import_preview');
        $previewErrors = session('fuel_rate_import_errors', []);
        $previewStats = session('fuel_rate_import_stats');

        return view('fuel_rates.index', compact(
            'rates',
            'month',
            'year',
            'search',
            'totalDays',
            'latestRate',
            'holidayCount',
            'previewRows',
            'previewErrors',
            'previewStats'
        ));
    }

    /**
     * Exact date lookup (+ optional month calendar map for frozen/weekend highlighting).
     */
    public function lookup(Request $request)
    {
        if ($request->filled('month')) {
            try {
                $m = Carbon::parse($request->query('month') . '-01');
            } catch (\Throwable $e) {
                return response()->json(['error' => 'Invalid month format.'], 422);
            }
            $rows = FuelRate::whereYear('rate_date', $m->year)
                ->whereMonth('rate_date', $m->month)
                ->get()
                ->mapWithKeys(function (FuelRate $r) {
                    $iso = $r->rate_date->toDateString();
                    return [$iso => [
                        'premier_rate' => $r->premier_rate !== null ? (float) $r->premier_rate : null,
                        'diesel_rate' => $r->diesel_rate !== null ? (float) $r->diesel_rate : null,
                        'is_holiday' => (bool) $r->is_holiday,
                        'remarks' => $r->remarks,
                    ]];
                });

            return response()->json([
                'month' => $m->format('Y-m'),
                'days_in_month' => $m->daysInMonth,
                'dates' => $rows,
            ]);
        }

        $date = (string) $request->query('date', now()->toDateString());
        return response()->json(FuelRate::lookupForDate($date));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'rate_date' => ['required', 'date'],
            'premier_rate' => ['nullable', 'numeric', 'min:0'],
            'diesel_rate' => ['nullable', 'numeric', 'min:0'],
            'is_holiday' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $date = Carbon::parse($validated['rate_date'])->toDateString();
        $existing = FuelRate::whereDate('rate_date', $date)->first();
        if ($existing) {
            return back()->withInput()->with('error', "Rate for {$date} already exists. Please use Edit or confirm an explicit update.");
        }

        $rate = FuelRate::create([
            'rate_date' => $date,
            'premier_rate' => $validated['premier_rate'] !== '' ? $validated['premier_rate'] : null,
            'diesel_rate' => $validated['diesel_rate'] !== '' ? $validated['diesel_rate'] : null,
            'is_holiday' => $request->boolean('is_holiday'),
            'remarks' => $validated['remarks'] ?? null,
            'source' => 'manual',
            'updated_by' => Auth::id(),
        ]);

        ActivityLog::record(
            action: 'created',
            module: 'FuelRates',
            description: "Added fuel rate for {$date} (Premier: {$rate->premier_rate}, Diesel: {$rate->diesel_rate}).",
            subject: $rate
        );

        return back()->with('success', "Fuel rate for {$date} saved successfully.");
    }

    public function update(Request $request, FuelRate $fuelRate)
    {
        $validated = $request->validate([
            'premier_rate' => ['nullable', 'numeric', 'min:0'],
            'diesel_rate' => ['nullable', 'numeric', 'min:0'],
            'is_holiday' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $fuelRate->update([
            'premier_rate' => $validated['premier_rate'] !== '' ? $validated['premier_rate'] : null,
            'diesel_rate' => $validated['diesel_rate'] !== '' ? $validated['diesel_rate'] : null,
            'is_holiday' => $request->boolean('is_holiday'),
            'remarks' => $validated['remarks'] ?? null,
            'updated_by' => Auth::id(),
        ]);

        ActivityLog::record(
            action: 'updated',
            module: 'FuelRates',
            description: "Updated fuel rate for {$fuelRate->rate_date->toDateString()}.",
            subject: $fuelRate
        );

        return back()->with('success', 'Fuel rate updated for ' . $fuelRate->rate_date->format('d-M-Y') . '.');
    }

    public function destroy(FuelRate $fuelRate)
    {
        $date = $fuelRate->rate_date->toDateString();
        $fuelRate->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'FuelRates',
            description: "Removed fuel rate record for {$date}."
        );

        return back()->with('success', "Fuel rate record for {$date} removed.");
    }

    /**
     * Parse uploaded CSV or XLSX sheet (flat or 12-month matrix) into a validated preview queue.
     */
    public function parseImport(Request $request)
    {
        $request->validate([
            'rate_file' => ['required', 'file', 'mimes:csv,txt,xlsx', 'max:10240'],
        ]);

        $file = $request->file('rate_file');
        $ext = strtolower($file->getClientOriginalExtension());

        try {
            $rawRows = $ext === 'xlsx'
                ? $this->readXlsxRows($file->getRealPath())
                : $this->readCsvRows($file->getRealPath());
        } catch (\Throwable $e) {
            return back()->with('error', 'Unable to read uploaded file: ' . $e->getMessage());
        }

        if (empty($rawRows)) {
            return back()->with('error', 'The uploaded file appears empty.');
        }

        $parsed = $this->extractRatesFromGrid($rawRows);
        $validRows = $parsed['rows'];
        $errors = $parsed['errors'];

        if (empty($validRows) && empty($errors)) {
            return back()->with('error', 'No recognizable Date / Premier / Diesel rate columns were found in this file.');
        }

        $existingDates = FuelRate::whereIn('rate_date', array_column($validRows, 'rate_date'))
            ->get()
            ->keyBy(fn (FuelRate $r) => $r->rate_date->toDateString());

        $newCount = 0;
        $dupDbCount = 0;
        foreach ($validRows as &$r) {
            if ($existingDates->has($r['rate_date'])) {
                $dbRow = $existingDates->get($r['rate_date']);
                $r['status'] = 'duplicate_db';
                $r['existing_premier'] = $dbRow->premier_rate !== null ? (float) $dbRow->premier_rate : null;
                $r['existing_diesel'] = $dbRow->diesel_rate !== null ? (float) $dbRow->diesel_rate : null;
                $dupDbCount++;
            } else {
                $r['status'] = 'new';
                $r['existing_premier'] = null;
                $r['existing_diesel'] = null;
                $newCount++;
            }
        }
        unset($r);

        session([
            'fuel_rate_import_preview' => $validRows,
            'fuel_rate_import_errors' => $errors,
            'fuel_rate_import_stats' => [
                'file_name' => $file->getClientOriginalName(),
                'total_parsed' => count($validRows),
                'new_count' => $newCount,
                'duplicate_db_count' => $dupDbCount,
                'error_count' => count($errors),
            ],
        ]);

        return redirect()->route('fuel-rates.index')->with('success', 'Parsed ' . count($validRows) . ' date entries. Please review the preview and confirm before saving.');
    }

    public function confirmImport(Request $request)
    {
        $rows = session('fuel_rate_import_preview', []);
        if (empty($rows)) {
            return redirect()->route('fuel-rates.index')->with('error', 'No pending import preview found. Please upload a file first.');
        }

        $updateExisting = $request->boolean('update_existing');
        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $userId = Auth::id();

        DB::transaction(function () use ($rows, $updateExisting, $userId, &$inserted, &$updated, &$skipped) {
            foreach ($rows as $row) {
                $existing = FuelRate::whereDate('rate_date', $row['rate_date'])->first();
                if ($existing) {
                    if (!$updateExisting) {
                        $skipped++;
                        continue;
                    }
                    $existing->update([
                        'premier_rate' => $row['premier_rate'],
                        'diesel_rate' => $row['diesel_rate'],
                        'is_holiday' => $row['is_holiday'] ?? false,
                        'source' => 'excel_import',
                        'updated_by' => $userId,
                    ]);
                    $updated++;
                } else {
                    FuelRate::create([
                        'rate_date' => $row['rate_date'],
                        'premier_rate' => $row['premier_rate'],
                        'diesel_rate' => $row['diesel_rate'],
                        'is_holiday' => $row['is_holiday'] ?? false,
                        'source' => 'excel_import',
                        'updated_by' => $userId,
                    ]);
                    $inserted++;
                }
            }
        });

        session()->forget(['fuel_rate_import_preview', 'fuel_rate_import_errors', 'fuel_rate_import_stats']);

        ActivityLog::record(
            action: 'imported',
            module: 'FuelRates',
            description: "Imported fuel rates: {$inserted} added, {$updated} updated, {$skipped} duplicates preserved."
        );

        return redirect()->route('fuel-rates.index')->with(
            'success',
            "Fuel rate import complete: {$inserted} added, {$updated} updated, {$skipped} historical duplicates preserved."
        );
    }

    public function cancelImport()
    {
        session()->forget(['fuel_rate_import_preview', 'fuel_rate_import_errors', 'fuel_rate_import_stats']);
        return redirect()->route('fuel-rates.index')->with('success', 'Import preview cleared.');
    }

    public function sampleDownload()
    {
        $headers = ['Date', 'Premier Rate (PKR)', 'Diesel Rate (PKR)', 'Holiday (Optional)'];
        $rows = [
            ['2026-12-08', 314.00, 343.00, 'No'],
            ['2026-12-09', 314.00, 343.00, 'No'],
            ['2026-12-25', '', '', 'Yes'],
        ];
        $tmpFile = XlsxExporter::generate($headers, $rows, 'Fuel Rates Template');

        return response()->download($tmpFile, 'fuel-rates-import-template.xlsx')->deleteFileAfterSend(true);
    }

    /* --------------------------------------------------------------------- */
    /* Parsers supporting both Flat and 12-Month Side-by-Side Sheets          */
    /* --------------------------------------------------------------------- */

    protected function readCsvRows(string $path): array
    {
        $rows = [];
        if (($handle = fopen($path, 'r')) !== false) {
            while (($data = fgetcsv($handle)) !== false) {
                $rows[] = array_map(fn ($v) => trim((string) $v), $data);
            }
            fclose($handle);
        }
        return $rows;
    }

    protected function readXlsxRows(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw new \RuntimeException('Could not open XLSX archive.');
        }

        $sharedStrings = [];
        if (($ssXml = $zip->getFromName('xl/sharedStrings.xml')) !== false) {
            $sx = @simplexml_load_string($ssXml);
            if ($sx && isset($sx->si)) {
                foreach ($sx->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } elseif (isset($si->r)) {
                        $buf = '';
                        foreach ($si->r as $r) {
                            $buf .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $buf;
                    } else {
                        $sharedStrings[] = '';
                    }
                }
            }
        }

        $sheetXml = $zip->getFromName('xl/worksheets/sheet1.xml');
        $zip->close();
        if ($sheetXml === false) {
            throw new \RuntimeException('No worksheet found inside XLSX.');
        }

        $sx = @simplexml_load_string($sheetXml);
        if (!$sx || !isset($sx->sheetData->row)) {
            return [];
        }

        $rows = [];
        foreach ($sx->sheetData->row as $rowNode) {
            $rowArr = [];
            foreach ($rowNode->c as $c) {
                $ref = (string) ($c['r'] ?? '');
                $colIdx = $this->colRefToIndex($ref);
                $type = (string) ($c['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $idx = (int) ($c->v ?? 0);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $val = (string) ($c->is->t ?? '');
                } else {
                    $val = (string) ($c->v ?? '');
                }
                while (count($rowArr) < $colIdx) {
                    $rowArr[] = '';
                }
                $rowArr[$colIdx] = trim($val);
            }
            $rows[] = $rowArr;
        }

        return $rows;
    }

    private function colRefToIndex(string $ref): int
    {
        $letters = preg_replace('/[^A-Z]/', '', strtoupper($ref));
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - 64);
        }
        return max(0, $index - 1);
    }

    protected function extractRatesFromGrid(array $grid): array
    {
        $rows = [];
        $errors = [];
        $seenDates = [];

        // Detect column blocks dynamically ("Date", "Premier...", "Diesel...") anywhere in header rows (first 5 rows)
        $blocks = [];
        $headerRowIdx = 0;
        for ($r = 0; $r < min(5, count($grid)); $r++) {
            $row = $grid[$r];
            $foundInRow = [];
            foreach ($row as $colIdx => $cell) {
                $lbl = strtolower(trim((string) $cell));
                if ($lbl === 'date' || str_starts_with($lbl, 'rate date')) {
                    $pCol = null;
                    $dCol = null;
                    for ($offset = 1; $offset <= 3; $offset++) {
                        $nextLbl = strtolower(trim((string) ($row[$colIdx + $offset] ?? '')));
                        if (str_contains($nextLbl, 'premier') || str_contains($nextLbl, 'petrol')) {
                            $pCol = $colIdx + $offset;
                        } elseif (str_contains($nextLbl, 'diesel')) {
                            $dCol = $colIdx + $offset;
                        }
                    }
                    if ($pCol !== null || $dCol !== null) {
                        $foundInRow[] = ['date' => $colIdx, 'premier' => $pCol, 'diesel' => $dCol];
                    }
                }
            }
            if (!empty($foundInRow)) {
                $blocks = $foundInRow;
                $headerRowIdx = $r;
                break;
            }
        }

        if (empty($blocks)) {
            $blocks = [['date' => 0, 'premier' => 1, 'diesel' => 2]];
            $headerRowIdx = -1;
        }

        for ($r = $headerRowIdx + 1; $r < count($grid); $r++) {
            $row = $grid[$r];
            foreach ($blocks as $block) {
                $rawDate = trim((string) ($row[$block['date']] ?? ''));
                $rawPrem = $block['premier'] !== null ? trim((string) ($row[$block['premier']] ?? '')) : '';
                $rawDies = $block['diesel'] !== null ? trim((string) ($row[$block['diesel']] ?? '')) : '';

                if ($rawDate === '' && $rawPrem === '' && $rawDies === '') {
                    continue;
                }

                // Skip both blank / dash empty holiday placeholder rows
                if (($rawPrem === '' || $rawPrem === '-') && ($rawDies === '' || $rawDies === '-')) {
                    continue;
                }

                $parsedDate = $this->parseFlexibleDate($rawDate);
                if (!$parsedDate) {
                    $errors[] = "Row " . ($r + 1) . ": Invalid date '{$rawDate}'.";
                    continue;
                }

                $premier = $this->parseRateNumber($rawPrem);
                $diesel = $this->parseRateNumber($rawDies);
                if ($rawPrem !== '' && $rawPrem !== '-' && $premier === null) {
                    $errors[] = "Row " . ($r + 1) . " ({$parsedDate}): Invalid Premier rate '{$rawPrem}'.";
                    continue;
                }
                if ($rawDies !== '' && $rawDies !== '-' && $diesel === null) {
                    $errors[] = "Row " . ($r + 1) . " ({$parsedDate}): Invalid Diesel rate '{$rawDies}'.";
                    continue;
                }

                if (isset($seenDates[$parsedDate])) {
                    $errors[] = "Duplicate date inside uploaded file skipped: {$parsedDate}.";
                    continue;
                }
                $seenDates[$parsedDate] = true;

                $rows[] = [
                    'rate_date' => $parsedDate,
                    'premier_rate' => $premier,
                    'diesel_rate' => $diesel,
                    'is_holiday' => false,
                ];
            }
        }

        usort($rows, fn ($a, $b) => strcmp($a['rate_date'], $b['rate_date']));

        return ['rows' => $rows, 'errors' => $errors];
    }

    private function parseFlexibleDate(string $val): ?string
    {
        if ($val === '') {
            return null;
        }
        // Excel serial number support
        if (is_numeric($val) && (int) $val > 25569) {
            try {
                return Carbon::createFromTimestampUTC(((int) $val - 25569) * 86400)->toDateString();
            } catch (\Throwable $e) {
                return null;
            }
        }
        try {
            return Carbon::parse($val)->toDateString();
        } catch (\Throwable $e) {
            return null;
        }
    }

    private function parseRateNumber(string $val): ?float
    {
        if ($val === '' || $val === '-') {
            return null;
        }
        $clean = str_replace([',', 'Rs.', 'Rs', 'PKR', '/-', ' '], '', $val);
        if (!is_numeric($clean)) {
            return null;
        }
        $num = (float) $clean;
        return $num >= 0 ? round($num, 2) : null;
    }
}
