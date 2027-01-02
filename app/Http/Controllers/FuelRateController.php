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
    private function getFuelSettings(): array
    {
        return FuelRate::getSettings();
    }

    public function index(Request $request)
    {
        $month = $request->query('month', '');
        $year = $request->query('year', '');
        $search = trim((string) $request->query('search', ''));
        $perPage = 7;

        $query = FuelRate::query()->orderByDesc('rate_date');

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

        $rates = $query->paginate($perPage)->withQueryString();
        $totalDays = FuelRate::count();
        $latestRate = FuelRate::where(function ($q) {
            $q->whereNotNull('premier_rate')->orWhereNotNull('diesel_rate')->orWhereNotNull('cng_rate');
        })->orderByDesc('rate_date')->first();
        $previousRate = $latestRate
            ? FuelRate::whereDate('rate_date', '<', $latestRate->rate_date->toDateString())
                ->where(function ($q) {
                    $q->whereNotNull('premier_rate')->orWhereNotNull('diesel_rate')->orWhereNotNull('cng_rate');
                })
                ->orderByDesc('rate_date')
                ->first()
            : null;
        $holidayCount = FuelRate::where('is_holiday', true)->count();

        $previewRows = session('fuel_rate_import_preview');
        $previewErrors = session('fuel_rate_import_errors', []);
        $previewStats = session('fuel_rate_import_stats');
        $canUndoImport = session()->has('last_fuel_import_undo');
        $fuelSettings = $this->getFuelSettings();

        return view('fuel_rates.index', compact(
            'rates',
            'month',
            'year',
            'search',
            'perPage',
            'totalDays',
            'latestRate',
            'previousRate',
            'holidayCount',
            'previewRows',
            'previewErrors',
            'previewStats',
            'canUndoImport',
            'fuelSettings'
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
            $settings = FuelRate::getSettings();
            $rows = FuelRate::whereYear('rate_date', $m->year)
                ->whereMonth('rate_date', $m->month)
                ->get()
                ->mapWithKeys(function (FuelRate $r) {
                    $iso = $r->rate_date->toDateString();
                    return [$iso => [
                        'premier_rate' => $r->premier_rate !== null ? (float) $r->premier_rate : null,
                        'diesel_rate' => $r->diesel_rate !== null ? (float) $r->diesel_rate : null,
                        'cng_rate' => $r->cng_rate !== null ? (float) $r->cng_rate : null,
                        'is_holiday' => (bool) $r->is_holiday,
                        'remarks' => $r->remarks,
                    ]];
                });

            return response()->json([
                'month' => $m->format('Y-m'),
                'days_in_month' => $m->daysInMonth,
                'weekly_off_days' => $settings['weekly_off_days'] ?? ['Saturday', 'Sunday'],
                'exclude_holidays_from_billing' => (bool) ($settings['exclude_holidays_from_billing'] ?? true),
                'auto_mark_off_days' => (bool) ($settings['auto_mark_off_days'] ?? true),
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
            'active_fuel_tab' => ['nullable', 'in:petrol,diesel,cng,all'],
            'premier_rate' => ['nullable', 'numeric', 'min:0'],
            'diesel_rate' => ['nullable', 'numeric', 'min:0'],
            'cng_rate' => ['nullable', 'numeric', 'min:0'],
            'is_holiday' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $date = Carbon::parse($validated['rate_date'])->toDateString();
        $existing = FuelRate::whereDate('rate_date', $date)->first();
        $activeTab = $validated['active_fuel_tab'] ?? 'all';

        $newPremier = ($activeTab === 'petrol' || $activeTab === 'all') && ($validated['premier_rate'] ?? '') !== ''
            ? $validated['premier_rate']
            : $existing?->premier_rate;
        $newDiesel = ($activeTab === 'diesel' || $activeTab === 'all') && ($validated['diesel_rate'] ?? '') !== ''
            ? $validated['diesel_rate']
            : $existing?->diesel_rate;
        $newCng = ($activeTab === 'cng' || $activeTab === 'all') && ($validated['cng_rate'] ?? '') !== ''
            ? $validated['cng_rate']
            : $existing?->cng_rate;

        $rateData = [
            'premier_rate' => $newPremier,
            'diesel_rate' => $newDiesel,
            'cng_rate' => $newCng,
            'is_holiday' => $request->boolean('is_holiday'),
            'remarks' => ($validated['remarks'] ?? '') !== '' ? $validated['remarks'] : $existing?->remarks,
            'source' => 'manual',
            'updated_by' => Auth::id(),
        ];

        if ($existing) {
            $existing->update($rateData);
            $rate = $existing->fresh();
        } else {
            $rate = FuelRate::create(array_merge(['rate_date' => $date], $rateData));
        }

        ActivityLog::record(
            action: $existing ? 'updated' : 'created',
            module: 'FuelRates',
            description: ($existing ? 'Updated' : 'Added') . " fuel rate for {$date} (Premier: {$rate->premier_rate}, Diesel: {$rate->diesel_rate}, CNG: {$rate->cng_rate}).",
            subject: $rate
        );

        return back()->with('success', "Fuel rate for " . Carbon::parse($date)->format('d-M-Y') . ($existing ? ' updated' : ' saved') . " successfully.");
    }

    public function update(Request $request, FuelRate $fuelRate)
    {
        $validated = $request->validate([
            'premier_rate' => ['nullable', 'numeric', 'min:0'],
            'diesel_rate' => ['nullable', 'numeric', 'min:0'],
            'cng_rate' => ['nullable', 'numeric', 'min:0'],
            'is_holiday' => ['nullable', 'boolean'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $fuelRate->update([
            'premier_rate' => ($validated['premier_rate'] ?? '') !== '' ? $validated['premier_rate'] : $fuelRate->premier_rate,
            'diesel_rate' => ($validated['diesel_rate'] ?? '') !== '' ? $validated['diesel_rate'] : $fuelRate->diesel_rate,
            'cng_rate' => ($validated['cng_rate'] ?? '') !== '' ? $validated['cng_rate'] : $fuelRate->cng_rate,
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

    public function bulkDestroy(Request $request)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Only System Administrators can bulk delete fuel rate records.');
        }

        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one fuel rate record to delete.');
        }

        $deletedCount = FuelRate::whereIn('id', $ids->all())->delete();

        ActivityLog::record(
            action: 'deleted',
            module: 'FuelRates',
            description: "Bulk deleted {$deletedCount} fuel rate record(s)."
        );

        return back()->with('success', "{$deletedCount} selected fuel rate record(s) removed.");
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
                $r['existing_cng'] = $dbRow->cng_rate !== null ? (float) $dbRow->cng_rate : null;
                $dupDbCount++;
            } else {
                $r['status'] = 'new';
                $r['existing_premier'] = null;
                $r['existing_diesel'] = null;
                $r['existing_cng'] = null;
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
        $undoPayload = ['created_ids' => [], 'updated_snapshots' => []];

        DB::transaction(function () use ($rows, $updateExisting, $userId, &$inserted, &$updated, &$skipped, &$undoPayload) {
            foreach ($rows as $row) {
                $existing = FuelRate::whereDate('rate_date', $row['rate_date'])->first();
                if ($existing) {
                    if (!$updateExisting) {
                        $skipped++;
                        continue;
                    }
                    $undoPayload['updated_snapshots'][] = [
                        'id' => $existing->id,
                        'premier_rate' => $existing->premier_rate,
                        'diesel_rate' => $existing->diesel_rate,
                        'cng_rate' => $existing->cng_rate,
                        'is_holiday' => $existing->is_holiday,
                        'remarks' => $existing->remarks,
                        'source' => $existing->source,
                    ];
                    $existing->update([
                        'premier_rate' => $row['premier_rate'] ?? $existing->premier_rate,
                        'diesel_rate' => $row['diesel_rate'] ?? $existing->diesel_rate,
                        'cng_rate' => $row['cng_rate'] ?? $existing->cng_rate,
                        'is_holiday' => $row['is_holiday'] ?? false,
                        'source' => 'excel_import',
                        'updated_by' => $userId,
                    ]);
                    $updated++;
                } else {
                    $created = FuelRate::create([
                        'rate_date' => $row['rate_date'],
                        'premier_rate' => $row['premier_rate'],
                        'diesel_rate' => $row['diesel_rate'],
                        'cng_rate' => $row['cng_rate'] ?? null,
                        'is_holiday' => $row['is_holiday'] ?? false,
                        'source' => 'excel_import',
                        'updated_by' => $userId,
                    ]);
                    $undoPayload['created_ids'][] = $created->id;
                    $inserted++;
                }
            }
        });

        session()->forget(['fuel_rate_import_preview', 'fuel_rate_import_errors', 'fuel_rate_import_stats']);
        session(['last_fuel_import_undo' => $undoPayload]);

        ActivityLog::record(
            action: 'imported',
            module: 'FuelRates',
            description: "Imported fuel rates: {$inserted} added, {$updated} updated, {$skipped} duplicates preserved."
        );

        return redirect()->route('fuel-rates.index')->with(
            'success',
            "Fuel rate import complete: {$inserted} added, {$updated} updated, {$skipped} duplicates skipped."
        );
    }

    public function undoImport()
    {
        $undo = session('last_fuel_import_undo');
        if (empty($undo)) {
            return redirect()->route('fuel-rates.index')->with('error', 'No recent import available to undo.');
        }

        DB::transaction(function () use ($undo) {
            if (!empty($undo['created_ids'])) {
                FuelRate::whereIn('id', $undo['created_ids'])->delete();
            }
            if (!empty($undo['updated_snapshots'])) {
                foreach ($undo['updated_snapshots'] as $snap) {
                    FuelRate::where('id', $snap['id'])->update([
                        'premier_rate' => $snap['premier_rate'],
                        'diesel_rate' => $snap['diesel_rate'],
                        'cng_rate' => $snap['cng_rate'] ?? null,
                        'is_holiday' => $snap['is_holiday'],
                        'remarks' => $snap['remarks'],
                        'source' => $snap['source'],
                    ]);
                }
            }
        });

        session()->forget('last_fuel_import_undo');
        ActivityLog::record(action: 'reverted', module: 'FuelRates', description: 'Rolled back the last fuel rate Excel import.');

        return redirect()->route('fuel-rates.index')->with('success', 'Last Excel import rolled back successfully.');
    }

    public function exportRates(Request $request)
    {
        $query = FuelRate::query()->orderByDesc('rate_date');
        if ($request->filled('from_date')) {
            $query->whereDate('rate_date', '>=', $request->query('from_date'));
        }
        if ($request->filled('to_date')) {
            $query->whereDate('rate_date', '<=', $request->query('to_date'));
        }
        if ($request->filled('search')) {
            $s = trim((string) $request->query('search'));
            $query->where(function ($q) use ($s) {
                $q->where('rate_date', 'like', "%{$s}%")->orWhere('remarks', 'like', "%{$s}%");
            });
        }

        $rows = $query->get()->map(function (FuelRate $r, int $i) {
            return [
                str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT),
                $r->rate_date->format('d-m-Y'),
                $r->rate_date->format('l'),
                $r->premier_rate !== null ? (float) $r->premier_rate : '-',
                $r->diesel_rate !== null ? (float) $r->diesel_rate : '-',
                $r->cng_rate !== null ? (float) $r->cng_rate : '-',
                $r->is_holiday ? 'Holiday' : 'Working',
                $r->remarks ?: '-',
            ];
        })->all();

        $tmpFile = XlsxExporter::generate(
            ['Sr. No.', 'Date', 'Day', 'Petrol Rate (Rs.)', 'Diesel Rate (Rs.)', 'CNG Rate (Rs.)', 'Status', 'Remarks'],
            $rows,
            'Daily Fuel Rates'
        );

        return response()->download($tmpFile, 'Daily_Fuel_Rates_' . date('Y-m-d') . '.xlsx')->deleteFileAfterSend(true);
    }

    public function reportsJson(Request $request)
    {
        $query = FuelRate::query()->orderBy('rate_date');
        if ($request->filled('from_date')) {
            $query->whereDate('rate_date', '>=', $request->query('from_date'));
        }
        if ($request->filled('to_date')) {
            $query->whereDate('rate_date', '<=', $request->query('to_date'));
        }
        $rows = $query->get()->map(function (FuelRate $r, int $idx) {
            return [
                'sr' => str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT),
                'date' => $r->rate_date->format('d-m-Y'),
                'day' => $r->rate_date->format('l'),
                'premier_rate' => $r->premier_rate !== null ? number_format((float) $r->premier_rate, 2) : '-',
                'diesel_rate' => $r->diesel_rate !== null ? number_format((float) $r->diesel_rate, 2) : '-',
                'cng_rate' => $r->cng_rate !== null ? number_format((float) $r->cng_rate, 2) : '-',
                'status' => $r->is_holiday ? 'Holiday' : 'Working',
                'remarks' => $r->remarks ?: '-',
            ];
        })->values();

        return response()->json(['rows' => $rows]);
    }

    public function holidays(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $query = FuelRate::where('is_holiday', true)->orderByDesc('rate_date');
        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('rate_date', 'like', "%{$search}%")->orWhere('remarks', 'like', "%{$search}%");
            });
        }
        $holidays = $query->paginate(10)->withQueryString();
        $allHolidayDates = FuelRate::where('is_holiday', true)->get()->mapWithKeys(fn ($h) => [
            $h->rate_date->toDateString() => [
                'day' => $h->rate_date->format('l'),
                'remarks' => $h->remarks ?: 'Holiday',
            ],
        ]);
        $workingOverrideDates = FuelRate::where('is_holiday', false)
            ->pluck('rate_date')
            ->map(fn ($d) => $d->toDateString())
            ->values();
        $fuelSettings = $this->getFuelSettings();

        return view('fuel_rates.holidays', compact('holidays', 'allHolidayDates', 'workingOverrideDates', 'search', 'fuelSettings'));
    }

    public function storeHoliday(Request $request)
    {
        $validated = $request->validate([
            'holiday_date' => ['required', 'date'],
            'holiday_name' => ['nullable', 'string', 'max:120'],
            'remarks' => ['nullable', 'string', 'max:255'],
        ]);

        $date = Carbon::parse($validated['holiday_date'])->toDateString();
        $existing = FuelRate::whereDate('rate_date', $date)->first();
        $label = trim(($validated['holiday_name'] ?? '') . (($validated['holiday_name'] ?? '') && ($validated['remarks'] ?? '') ? ' — ' : '') . ($validated['remarks'] ?? '')) ?: 'Holiday';

        $holData = [
            'is_holiday' => true,
            'remarks' => $label,
            'premier_rate' => $existing?->premier_rate,
            'diesel_rate' => $existing?->diesel_rate,
            'cng_rate' => $existing?->cng_rate,
            'source' => 'holiday_manager',
            'updated_by' => Auth::id(),
        ];
        if ($existing) {
            $existing->update($holData);
        } else {
            FuelRate::create(array_merge(['rate_date' => $date], $holData));
        }

        ActivityLog::record(action: 'created', module: 'FuelRates', description: "Marked {$date} as Holiday ({$label}).");

        return back()->with('success', 'Holiday saved for ' . Carbon::parse($date)->format('d-M-Y') . ' and synced with Fuel Rates.');
    }

    public function destroyHoliday(FuelRate $fuelRate)
    {
        $date = $fuelRate->rate_date->format('d-M-Y');
        if ($fuelRate->premier_rate === null && $fuelRate->diesel_rate === null && $fuelRate->cng_rate === null) {
            $fuelRate->delete();
        } else {
            $fuelRate->update(['is_holiday' => false, 'remarks' => null]);
        }

        ActivityLog::record(action: 'deleted', module: 'FuelRates', description: "Removed holiday flag for {$date}.");

        return back()->with('success', "Holiday removed for {$date}.");
    }

    public function bulkDestroyHolidays(Request $request)
    {
        if (!Auth::user()?->isAdmin()) {
            abort(403, 'Only System Administrators can bulk delete holidays.');
        }

        $ids = collect($request->input('ids', []))
            ->map(fn ($v) => (int) $v)
            ->filter(fn ($v) => $v > 0)
            ->unique()
            ->values();

        if ($ids->isEmpty()) {
            return back()->with('error', 'Please select at least one holiday record to delete.');
        }

        $holidays = FuelRate::whereIn('id', $ids->all())->where('is_holiday', true)->get();
        $deletedCount = 0;

        foreach ($holidays as $fuelRate) {
            if ($fuelRate->premier_rate === null && $fuelRate->diesel_rate === null && $fuelRate->cng_rate === null) {
                $fuelRate->delete();
            } else {
                $fuelRate->update(['is_holiday' => false, 'remarks' => null]);
            }
            $deletedCount++;
        }

        if ($deletedCount > 0) {
            ActivityLog::record(action: 'deleted', module: 'FuelRates', description: "Bulk removed {$deletedCount} holiday record(s).");
        }

        return back()->with('success', "{$deletedCount} selected holiday record(s) removed.");
    }

    public function settings()
    {
        $fuelSettings = $this->getFuelSettings();
        $holidays = FuelRate::where('is_holiday', true)->orderByDesc('rate_date')->paginate(10);
        $allHolidayDates = FuelRate::where('is_holiday', true)->get()->mapWithKeys(fn ($h) => [
            $h->rate_date->toDateString() => [
                'day' => $h->rate_date->format('l'),
                'remarks' => $h->remarks ?: 'Holiday',
            ],
        ]);
        $workingOverrideDates = FuelRate::where('is_holiday', false)
            ->pluck('rate_date')
            ->map(fn ($d) => $d->toDateString())
            ->values();

        return view('fuel_rates.settings', compact('fuelSettings', 'holidays', 'allHolidayDates', 'workingOverrideDates'));
    }

    public function saveSettings(Request $request)
    {
        $current = $this->getFuelSettings();
        $scope = $request->input('scope', 'all');

        if ($scope === 'weekly_off' || $scope === 'all') {
            $current['weekly_off_days'] = array_values((array) $request->input('weekly_off_days', []));
        }
        if ($scope === 'general' || $scope === 'all') {
            $current['exclude_holidays_from_billing'] = $request->boolean('exclude_holidays_from_billing');
            $current['auto_mark_off_days'] = $request->boolean('auto_mark_off_days');
            $current['default_fuel_type'] = in_array($request->input('default_fuel_type'), ['Petrol', 'Diesel', 'CNG'], true)
                ? $request->input('default_fuel_type')
                : 'Petrol';
        }

        file_put_contents(storage_path('app/fuel_settings.json'), json_encode($current, JSON_PRETTY_PRINT));
        ActivityLog::record(action: 'updated', module: 'FuelRates', description: 'Updated Fuel Management settings.');

        return back()->with('success', 'Fuel Management settings saved and applied.');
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
                    $cCol = null;
                    for ($offset = 1; $offset <= 4; $offset++) {
                        $nextLbl = strtolower(trim((string) ($row[$colIdx + $offset] ?? '')));
                        if (str_contains($nextLbl, 'premier') || str_contains($nextLbl, 'petrol')) {
                            $pCol = $colIdx + $offset;
                        } elseif (str_contains($nextLbl, 'diesel')) {
                            $dCol = $colIdx + $offset;
                        } elseif (str_contains($nextLbl, 'cng')) {
                            $cCol = $colIdx + $offset;
                        }
                    }
                    if ($pCol !== null || $dCol !== null || $cCol !== null) {
                        $foundInRow[] = ['date' => $colIdx, 'premier' => $pCol, 'diesel' => $dCol, 'cng' => $cCol];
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
            $firstNonEmptyWidth = 0;
            foreach ($grid as $gRow) {
                $trimmed = array_values(array_filter($gRow, fn ($c) => trim((string) $c) !== ''));
                $firstNonEmptyWidth = max($firstNonEmptyWidth, count($trimmed));
            }
            if ($firstNonEmptyWidth > 4) {
                return [
                    'rows' => [],
                    'errors' => ["Column mismatch: Unrecognized header layout ({$firstNonEmptyWidth} columns). Expected Date, Premier/Petrol, Diesel (and optional CNG)."],
                ];
            }
            $blocks = [['date' => 0, 'premier' => 1, 'diesel' => 2, 'cng' => null]];
            $headerRowIdx = -1;
        }

        for ($r = $headerRowIdx + 1; $r < count($grid); $r++) {
            $row = $grid[$r];
            foreach ($blocks as $block) {
                $rawDate = trim((string) ($row[$block['date']] ?? ''));
                $rawPrem = $block['premier'] !== null ? trim((string) ($row[$block['premier']] ?? '')) : '';
                $rawDies = $block['diesel'] !== null ? trim((string) ($row[$block['diesel']] ?? '')) : '';
                $rawCng = ($block['cng'] ?? null) !== null ? trim((string) ($row[$block['cng']] ?? '')) : '';

                if ($rawDate === '' && $rawPrem === '' && $rawDies === '' && $rawCng === '') {
                    continue;
                }

                // Skip both blank / dash empty holiday placeholder rows
                if (($rawPrem === '' || $rawPrem === '-') && ($rawDies === '' || $rawDies === '-') && ($rawCng === '' || $rawCng === '-')) {
                    continue;
                }

                $parsedDate = $this->parseFlexibleDate($rawDate);
                if (!$parsedDate) {
                    $errors[] = "Row " . ($r + 1) . ": Invalid date '{$rawDate}'.";
                    continue;
                }

                $premier = $this->parseRateNumber($rawPrem);
                $diesel = $this->parseRateNumber($rawDies);
                $cng = $this->parseRateNumber($rawCng);
                if ($rawPrem !== '' && $rawPrem !== '-' && $premier === null) {
                    $errors[] = "Row " . ($r + 1) . " ({$parsedDate}): Invalid Premier rate '{$rawPrem}'.";
                    continue;
                }
                if ($rawDies !== '' && $rawDies !== '-' && $diesel === null) {
                    $errors[] = "Row " . ($r + 1) . " ({$parsedDate}): Invalid Diesel rate '{$rawDies}'.";
                    continue;
                }
                if ($rawCng !== '' && $rawCng !== '-' && $cng === null) {
                    $errors[] = "Row " . ($r + 1) . " ({$parsedDate}): Invalid CNG rate '{$rawCng}'.";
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
                    'cng_rate' => $cng,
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
