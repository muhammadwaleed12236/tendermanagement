<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Bill;
use App\Models\Department;
use App\Models\DepartmentBudgetHead;
use App\Models\DepartmentBudgetHeadQuarter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use ZipArchive;

class QuarterlyBudgetImportService
{
    /**
     * Find an existing annual budget head cleanly using:
     * Department ID + Normalized Financial Year + Normalized Account Head Code.
     * Never matches by description alone.
     */
    public function findMatchingHead(int $departmentId, string $yearNormKey, string $headCode): ?DepartmentBudgetHead
    {
        $exactCode = strtoupper(trim($headCode));
        $normCode = DepartmentBudgetHeadQuarter::normalizeHeadCode($headCode);

        $allDeptHeads = DepartmentBudgetHead::where('department_id', $departmentId)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        $pickByCode = function (\Illuminate\Support\Collection $pool) use ($exactCode, $normCode): ?DepartmentBudgetHead {
            $exact = $pool->first(fn (DepartmentBudgetHead $h) => strtoupper(trim((string) $h->head_code)) === $exactCode);
            if ($exact) {
                return $exact;
            }
            return $pool->first(fn (DepartmentBudgetHead $h) => DepartmentBudgetHeadQuarter::normalizeHeadCode($h->head_code) === $normCode);
        };

        $exactYearPool = $allDeptHeads->filter(fn (DepartmentBudgetHead $h) => DepartmentBudgetHeadQuarter::normalizeYearKey($h->year) === $yearNormKey);
        if ($match = $pickByCode($exactYearPool)) {
            return $match;
        }

        // Bridge single-year notation (e.g. "2026") <-> full FY ("2026-2027") if no match in exact FY
        if (preg_match('/^(\d{4})(?:-(\d{4}))?$/', $yearNormKey, $ym)) {
            $startYear = $ym[1];
            $compatPool = $allDeptHeads->filter(function (DepartmentBudgetHead $h) use ($yearNormKey, $startYear) {
                $hk = DepartmentBudgetHeadQuarter::normalizeYearKey($h->year);
                if (strlen($yearNormKey) > 4) {
                    return $hk === $startYear;
                }
                return str_starts_with($hk, $startYear . '-');
            });
            if ($match = $pickByCode($compatPool)) {
                return $match;
            }
        }

        return null;
    }

    /**
     * Find an existing head in the same department & compatible year by case-insensitive normalized name.
     */
    public function findMatchingHeadByName(int $departmentId, string $yearNormKey, string $headName): ?DepartmentBudgetHead
    {
        $normName = strtolower(preg_replace('/\s+/', ' ', trim($headName)));
        if ($normName === '') {
            return null;
        }

        $allDeptHeads = DepartmentBudgetHead::where('department_id', $departmentId)
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get();

        return $allDeptHeads->first(function (DepartmentBudgetHead $h) use ($yearNormKey, $normName) {
            $hk = DepartmentBudgetHeadQuarter::normalizeYearKey($h->year);
            $yearCompat = ($hk === $yearNormKey)
                || (preg_match('/^(\d{4})/', $yearNormKey, $ym) && ($hk === $ym[1] || str_starts_with($hk, $ym[1] . '-')));
            if (!$yearCompat) {
                return false;
            }
            return strtolower(preg_replace('/\s+/', ' ', trim((string) $h->head_name))) === $normName;
        });
    }

    /**
     * Process a batch of parsed quarterly budget rows atomically inside a DB transaction.
     * Enforces rolling/latest-quarter replacement so only ONE visible row exists per budget head,
     * while maintaining per-quarter records in department_budget_head_quarters for the Four-Quarter Summary.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @param  string  $selectedYear
     * @param  string  $selectedQuarter
     * @param  string  $importMode
     * @param  Department|null  $lockedDepartment  When provided (e.g. Department View), enforces strict department lock
     * @param  bool  $enforceSelectedYear  When true, rejects rows belonging to a different financial year
     * @return array{created: int, updated: int, affected_departments: int, year: string, quarter: string}
     */
    public function processBatch(
        array $rows,
        string $selectedYear,
        string $selectedQuarter,
        string $importMode = 'cumulative_ytd',
        ?Department $lockedDepartment = null,
        bool $enforceSelectedYear = false
    ): array {
        $selectedCleanYear = DepartmentBudgetHeadQuarter::stripFyPrefix($selectedYear);
        $selectedYearNorm = DepartmentBudgetHeadQuarter::normalizeYearKey($selectedYear);
        $selectedQuarterNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($selectedQuarter);

        $deptByCode = Department::all()->keyBy(fn ($d) => strtoupper(trim((string) $d->code)));
        $createdCount = 0;
        $updatedCount = 0;

        DB::transaction(function () use (
            $rows,
            $selectedCleanYear,
            $selectedYearNorm,
            $selectedQuarterNum,
            $selectedQuarter,
            $importMode,
            $lockedDepartment,
            $enforceSelectedYear,
            $deptByCode,
            &$createdCount,
            &$updatedCount
        ) {
            $seenBatchKeys = [];
            $affectedDepartments = [];

            foreach ($rows as $idx => $row) {
                $rowNum = $idx + 1;

                $rawYear = trim((string) ($row['year'] ?? $selectedCleanYear));
                $cleanYear = DepartmentBudgetHeadQuarter::stripFyPrefix($rawYear) ?: $selectedCleanYear;
                $yearNormKey = DepartmentBudgetHeadQuarter::normalizeYearKey($cleanYear);

                if ($enforceSelectedYear && $selectedYearNorm !== '' && $yearNormKey !== $selectedYearNorm) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Financial Year '{$cleanYear}' does not match selected Financial Year '{$selectedCleanYear}'.",
                    ]);
                }

                // Prefer the explicitly chosen quarter when valid, otherwise row quarter
                $rawRowQuarter = trim((string) ($row['quarter'] ?? ''));
                $rowQuarterNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($rawRowQuarter);
                if ($selectedQuarterNum !== null && $rowQuarterNum !== null && $rowQuarterNum !== $selectedQuarterNum && $lockedDepartment !== null) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Row Quarter '{$rawRowQuarter}' does not match selected Quarter '{$selectedQuarter}'.",
                    ]);
                }
                $quarterNumber = $lockedDepartment !== null
                    ? ($selectedQuarterNum ?? $rowQuarterNum)
                    : ($rowQuarterNum ?? $selectedQuarterNum);

                $costCenter = strtoupper(trim((string) ($row['cost_center'] ?? '')));
                $deptNameInRow = trim((string) ($row['department_name'] ?? ''));

                if ($lockedDepartment !== null) {
                    $lockedCode = strtoupper(trim((string) $lockedDepartment->code));
                    if ($costCenter !== '' && $costCenter !== $lockedCode) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Cost Center '{$costCenter}' belongs to a different department. This import is locked to {$lockedDepartment->name} ({$lockedDepartment->code}).",
                        ]);
                    }
                    if ($deptNameInRow !== '' && $costCenter === '' && strcasecmp($deptNameInRow, trim((string) $lockedDepartment->name)) !== 0) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Department '{$deptNameInRow}' does not match {$lockedDepartment->name} ({$lockedDepartment->code}).",
                        ]);
                    }
                    $dept = $lockedDepartment;
                    $costCenter = $lockedCode;
                } else {
                    if ($costCenter === '' || !$deptByCode->has($costCenter)) {
                        throw ValidationException::withMessages([
                            'rows_json' => "Row {$rowNum}: Cost Center '{$costCenter}' does not exist in Departments & Cost Centres Details.",
                        ]);
                    }
                    /** @var Department $dept */
                    $dept = $deptByCode->get($costCenter);
                }

                $accountHead = strtoupper(trim((string) ($row['account_head'] ?? '')));
                $headCodeNorm = DepartmentBudgetHeadQuarter::normalizeHeadCode($accountHead);
                $headDesc = trim((string) ($row['head_description'] ?? ''));

                $originalBudget = is_numeric($row['original_budget'] ?? null) ? (float) $row['original_budget'] : -1;
                $expenditure = is_numeric($row['expenditure'] ?? 0) ? (float) $row['expenditure'] : -1;
                $releasedBudget = is_numeric($row['released_budget'] ?? null) ? (float) $row['released_budget'] : -1;
                $hasExplicitBalance = !empty($row['has_explicit_balance'])
                    || (isset($row['released_budget_balance']) && $row['released_budget_balance'] !== '' && $row['released_budget_balance'] !== null);
                $releasedBalance = is_numeric($row['released_budget_balance'] ?? null)
                    ? (float) $row['released_budget_balance']
                    : max(0, $releasedBudget - max(0, $expenditure));

                if ($accountHead === '' || $headDesc === '') {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Account Head and Head Description are required.",
                    ]);
                }

                if ($cleanYear === '' || $quarterNumber === null) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Valid Financial Year and Quarter (Q1–Q4 / 1st Qtr–4th Qtr) are required.",
                    ]);
                }

                if ($originalBudget < 0 || $expenditure < 0 || $releasedBudget < 0 || $releasedBalance < 0) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Budget, expenditure, released, and balance amounts must be non-negative numbers.",
                    ]);
                }

                // Prevent duplicate account heads within the same batch
                $dupKey = "{$dept->id}|{$yearNormKey}|{$headCodeNorm}";
                if (isset($seenBatchKeys[$dupKey])) {
                    throw ValidationException::withMessages([
                        'rows_json' => "Row {$rowNum}: Duplicate Account Head '{$accountHead}' detected for {$costCenter} ({$cleanYear}) within this file.",
                    ]);
                }
                $seenBatchKeys[$dupKey] = true;

                $result = $this->upsertQuarterlyAllocation(
                    department: $dept,
                    cleanYear: $cleanYear,
                    yearNormKey: $yearNormKey,
                    quarterNumber: $quarterNumber,
                    headCode: $accountHead,
                    headName: $headDesc,
                    billToName: $dept->cost_center_description ?: $dept->name,
                    originalBudget: $originalBudget,
                    expenditure: $expenditure,
                    releasedBudget: $releasedBudget,
                    releasedBalance: $releasedBalance,
                    hasExplicitBalance: $hasExplicitBalance,
                    importMode: $importMode,
                    remarks: "Quarterly Import ({$cleanYear} - " . DepartmentBudgetHeadQuarter::canonicalQuarterLabel($quarterNumber) . ")",
                    rowNum: $rowNum,
                    validateOriginalConflict: true
                );

                if ($result['created']) {
                    $createdCount++;
                } else {
                    $updatedCount++;
                }

                $affectedDepartments[$dept->id] = $dept;
            }

            foreach ($affectedDepartments as $dept) {
                $dept->update([
                    'budget_allocated' => (float) $dept->budgetHeads()->sum('original_budget'),
                ]);
            }

            ActivityLog::record(
                action: 'updated',
                module: 'Department Budget Allocations',
                description: ($lockedDepartment ? "[{$lockedDepartment->name}] Quarterly import" : 'Bulk budget import')
                    . " ({$selectedCleanYear} - {$selectedQuarter}): {$createdCount} created, {$updatedCount} updated."
            );
        });

        return [
            'created' => $createdCount,
            'updated' => $updatedCount,
            'affected_departments' => count($rows),
            'year' => $selectedCleanYear,
            'quarter' => $selectedQuarter,
        ];
    }

    /**
     * Upsert ONE consolidated annual DepartmentBudgetHead per (department, year, head_code) and update
     * its visible row to the latest imported quarter (no duplicate visible rows, Original Budget preserved),
     * while saving quarter-wise progression in department_budget_head_quarters for the Four-Quarter Summary.
     */
    public function upsertQuarterlyAllocation(
        Department $department,
        string $cleanYear,
        string $yearNormKey,
        int $quarterNumber,
        string $headCode,
        string $headName,
        ?string $billToName,
        float $originalBudget,
        float $expenditure,
        float $releasedBudget,
        float $releasedBalance,
        bool $hasExplicitBalance,
        string $importMode = 'cumulative_ytd',
        ?string $remarks = null,
        ?int $rowNum = null,
        bool $validateOriginalConflict = true
    ): array {
        $canonicalQuarter = DepartmentBudgetHeadQuarter::canonicalQuarterLabel($quarterNumber);
        $existingHead = $this->findMatchingHead($department->id, $yearNormKey, $headCode);

        if (!$existingHead) {
            $formulaBal = max(0.0, $releasedBudget - $expenditure);
            $isNonFormulaClientOverride = $hasExplicitBalance && abs($releasedBalance - $formulaBal) > 0.05;

            $head = DepartmentBudgetHead::create([
                'department_id' => $department->id,
                'year' => $cleanYear,
                'quarter' => $canonicalQuarter,
                'import_mode' => $importMode,
                'head_code' => $headCode,
                'head_name' => $headName,
                'bill_to_name' => $billToName ?: ($department->cost_center_description ?: $department->name),
                'original_budget' => $originalBudget,
                'expenditure' => $expenditure,
                'released_budget' => $releasedBudget,
                'client_released_balance' => $isNonFormulaClientOverride ? $releasedBalance : null,
                'legacy_released_offset' => 0,
                'remarks' => $remarks,
            ]);

            DepartmentBudgetHeadQuarter::create([
                'department_budget_head_id' => $head->id,
                'department_id' => $department->id,
                'financial_year' => $cleanYear,
                'quarter_number' => $quarterNumber,
                'quarter_label' => $canonicalQuarter,
                'released_budget' => $releasedBudget,
                'ytd_released_budget' => $releasedBudget,
                'expenditure' => $expenditure,
                'ytd_expenditure' => $expenditure,
                'released_budget_balance' => $releasedBalance,
                'remarks' => $remarks,
            ]);

            return ['head' => $this->reconcileHeadTotals($head), 'created' => true];
        }

        // Preserve annual Original Budget: never zero it on later-quarter updates when a sheet leaves 0.
        $existingOrig = (float) $existingHead->original_budget;
        $effectiveOriginalBudget = $originalBudget > 0 ? $originalBudget : ($existingOrig > 0 ? $existingOrig : 0.0);
        if ($validateOriginalConflict && $existingOrig > 0 && $originalBudget > 0 && abs($existingOrig - $originalBudget) > 0.01) {
            $prefix = $rowNum ? "Row {$rowNum}: " : '';
            throw ValidationException::withMessages([
                'rows_json' => "{$prefix}Original Budget mismatch for Account Head '{$headCode}' ({$department->code} / {$cleanYear}): file has PKR "
                    . number_format($originalBudget, 2) . ', but existing approved annual Original Budget is PKR ' . number_format($existingOrig, 2) . '.',
            ]);
        }

        $linkedBills = Bill::where('budget_head_id', $existingHead->id)
            ->where('status', '!=', 'cancelled')
            ->get(['id', 'quarter', 'invoice_date', 'net_amount']);
        $billsByQ = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        foreach ($linkedBills as $lb) {
            $bq = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                ?? ($lb->invoice_date ? DepartmentBudgetHeadQuarter::normalizeQuarterNumber(Bill::determineQuarter($lb->invoice_date)) : null)
                ?? 1;
            $billsByQ[$bq] += (float) ($lb->net_amount ?? 0);
        }
        $totalLinkedBillSum = array_sum($billsByQ);
        $quarterBillSum = $billsByQ[$quarterNumber] ?? 0.0;

        // Backfill legacy pre-quarter snapshot once so Four-Quarter Summary retains prior quarter info cleanly.
        if ($existingHead->quarters()->count() === 0 && ((float) $existingHead->released_budget > 0 || (float) $existingHead->expenditure > 0)) {
            $legacyQNum = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($existingHead->quarter) ?? 1;
            if ($legacyQNum !== $quarterNumber) {
                $legacyOtherBills = $totalLinkedBillSum - ($billsByQ[$legacyQNum] ?? 0.0);
                $legacyExp = max($billsByQ[$legacyQNum] ?? 0.0, max(0.0, (float) $existingHead->expenditure - max(0.0, $legacyOtherBills)));
                DepartmentBudgetHeadQuarter::create([
                    'department_budget_head_id' => $existingHead->id,
                    'department_id' => $department->id,
                    'financial_year' => DepartmentBudgetHeadQuarter::stripFyPrefix($existingHead->year) ?: $cleanYear,
                    'quarter_number' => $legacyQNum,
                    'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($legacyQNum),
                    'released_budget' => (float) $existingHead->released_budget,
                    'ytd_released_budget' => (float) $existingHead->released_budget,
                    'expenditure' => $legacyExp,
                    'ytd_expenditure' => $legacyExp,
                    'released_budget_balance' => max(0.0, (float) $existingHead->released_budget - $legacyExp),
                    'remarks' => $existingHead->remarks,
                ]);
            }
        }

        $existingQuarters = $existingHead->quarters()->get()->keyBy('quarter_number');
        $priorQuartersRel = (float) $existingQuarters->filter(fn ($qr) => (int) $qr->quarter_number < $quarterNumber)->sum('released_budget');
        $priorQuartersStoredExp = (float) $existingQuarters->filter(fn ($qr) => (int) $qr->quarter_number < $quarterNumber)->sum('expenditure');
        $priorBillsSum = 0.0;
        for ($qq = 1; $qq < $quarterNumber; $qq++) {
            $priorBillsSum += $billsByQ[$qq];
        }
        $priorEffectiveExp = max($priorQuartersStoredExp, $priorBillsSum);

        if ($importMode === 'incremental') {
            $existingSameQ = $existingQuarters->get($quarterNumber);
            $quarterRelValue = round(($existingSameQ ? (float) $existingSameQ->released_budget : 0.0) + $releasedBudget, 2);
            $existingSameNonBill = $existingSameQ ? max(0.0, (float) $existingSameQ->expenditure - $quarterBillSum) : 0.0;
            $quarterExpValue = round($quarterBillSum + $existingSameNonBill + $expenditure, 2);
        } else {
            // Cumulative YTD (default): preserve Q1 release when Q2+ enters an incremental (< prior) tranche
            if ($priorQuartersRel > 0 && $releasedBudget > 0 && $releasedBudget < $priorQuartersRel) {
                $quarterRelValue = round($releasedBudget, 2);
            } else {
                $quarterRelValue = round(max(0.0, $releasedBudget - $priorQuartersRel), 2);
            }
            $quarterExpValue = round($quarterBillSum + max(0.0, $expenditure - $priorEffectiveExp - $quarterBillSum), 2);
        }

        DepartmentBudgetHeadQuarter::updateOrCreate(
            [
                'department_budget_head_id' => $existingHead->id,
                'quarter_number' => $quarterNumber,
            ],
            [
                'department_id' => $department->id,
                'financial_year' => $cleanYear,
                'quarter_label' => $canonicalQuarter,
                'released_budget' => $quarterRelValue,
                'ytd_released_budget' => $releasedBudget,
                'expenditure' => $quarterExpValue,
                'ytd_expenditure' => max($totalLinkedBillSum, $expenditure),
                'released_budget_balance' => $releasedBalance,
                'remarks' => $remarks,
            ]
        );

        // Preserve client_released_balance ONLY when Excel balance encodes a genuine non-formula override
        $formulaBal = max(0.0, $releasedBudget - $expenditure);
        $isNonFormulaClientOverride = $hasExplicitBalance && abs($releasedBalance - $formulaBal) > 0.05;

        $existingHead->update([
            'year' => $cleanYear,
            'import_mode' => $importMode,
            'head_code' => $headCode !== '' ? $headCode : $existingHead->head_code,
            'head_name' => $headName !== '' ? $headName : $existingHead->head_name,
            'bill_to_name' => $billToName ?: ($existingHead->bill_to_name ?: ($department->cost_center_description ?: $department->name)),
            'original_budget' => $effectiveOriginalBudget,
            'client_released_balance' => $isNonFormulaClientOverride ? max(0.0, $releasedBalance - max(0.0, $totalLinkedBillSum - $expenditure)) : null,
            'remarks' => $remarks ?? $existingHead->remarks,
        ]);

        $reconciledHead = $this->reconcileHeadTotals($existingHead);

        return ['head' => $reconciledHead, 'created' => false];
    }

    /**
     * Recompute cumulative YTD released/expenditure/balances across Q1..Q4 and sync parent DepartmentBudgetHead totals
     * without duplicating bill expenditure across quarters or losing prior quarter releases.
     */
    public function reconcileHeadTotals(DepartmentBudgetHead $head): DepartmentBudgetHead
    {
        $head->refresh();
        $cleanYear = DepartmentBudgetHeadQuarter::stripFyPrefix((string) $head->year) ?: '2026-2027';

        $linkedBills = Bill::where('budget_head_id', $head->id)
            ->where('status', '!=', 'cancelled')
            ->get(['id', 'quarter', 'invoice_date', 'net_amount']);
        $billsByQ = [1 => 0.0, 2 => 0.0, 3 => 0.0, 4 => 0.0];
        foreach ($linkedBills as $lb) {
            $bq = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($lb->quarter)
                ?? ($lb->invoice_date ? DepartmentBudgetHeadQuarter::normalizeQuarterNumber(Bill::determineQuarter($lb->invoice_date)) : null)
                ?? 1;
            $billsByQ[$bq] += (float) ($lb->net_amount ?? 0);
        }
        $totalLinkedBillSum = array_sum($billsByQ);

        $qRows = $head->quarters()->orderBy('quarter_number')->get();
        if ($qRows->isEmpty()) {
            $headExp = round(max($totalLinkedBillSum, (float) $head->expenditure), 2);
            $head->update(['expenditure' => $headExp]);
            return $head->fresh();
        }

        $runningRel = 0.0;
        $runningExp = 0.0;
        $unallocatedBills = 0.0;
        foreach ([1, 2, 3, 4] as $qn) {
            if (!$qRows->contains(fn ($qr) => (int) $qr->quarter_number === $qn)) {
                $unallocatedBills += $billsByQ[$qn];
            }
        }

        foreach ($qRows as $qr) {
            $qn = (int) $qr->quarter_number;
            $qBills = $billsByQ[$qn] ?? 0.0;
            $qExp = round(max($qBills, (float) $qr->expenditure), 2);
            $qRel = round(max(0.0, (float) $qr->released_budget), 2);
            $runningRel += $qRel;
            $runningExp += $qExp;
            $qRunningBal = round(max(0.0, $runningRel - $runningExp - $unallocatedBills), 2);

            $qr->update([
                'financial_year' => $cleanYear,
                'quarter_label' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($qn),
                'released_budget' => $qRel,
                'expenditure' => $qExp,
                'ytd_released_budget' => round($runningRel, 2),
                'ytd_expenditure' => round($runningExp, 2),
                'released_budget_balance' => $qRunningBal,
            ]);
        }

        $latestQNum = (int) ($qRows->last()->quarter_number ?? (DepartmentBudgetHeadQuarter::normalizeQuarterNumber($head->quarter) ?? 1));
        $totalExp = round(max($totalLinkedBillSum, $runningExp + $unallocatedBills), 2);
        $totalRel = round($runningRel, 2);

        $updates = [
            'year' => $cleanYear,
            'quarter' => DepartmentBudgetHeadQuarter::canonicalQuarterLabel($latestQNum),
            'released_budget' => $totalRel,
            'expenditure' => $totalExp,
        ];
        if ($head->client_released_balance !== null) {
            $updates['client_released_balance'] = min((float) $head->client_released_balance, round(max(0.0, $totalRel - $totalExp), 2));
        }

        $head->update($updates);
        return $head->fresh();
    }

    /**
     * Parse uploaded .xlsx or .csv file into normalized row arrays matching the Bulk Import preview format.
     * Supports header-based column detection OR fixed 9/10-column spreadsheet layout.
     *
     * @return array{rows: array<int, array<string, mixed>>, ignored_totals: int}
     */
    public function parseUploadedSpreadsheet(
        UploadedFile $file,
        string $defaultYear,
        string $defaultQuarter,
        ?Department $lockedDepartment = null,
        string $schemaContext = 'auto'
    ): array {
        $ext = strtolower($file->getClientOriginalExtension());
        $rawMatrix = match ($ext) {
            'csv', 'txt', 'tsv' => $this->readDelimitedMatrix($file->getRealPath(), $ext === 'tsv' ? "\t" : ','),
            'xlsx' => $this->readXlsxMatrix($file->getRealPath()),
            default => throw ValidationException::withMessages([
                'excel_file' => 'Unsupported file format. Please upload an .xlsx or .csv Excel file (or paste Excel rows).',
            ]),
        };

        $nonEmpty = array_values(array_filter($rawMatrix, function ($row) {
            foreach ($row as $cell) {
                if (trim((string) $cell) !== '') {
                    return true;
                }
            }
            return false;
        }));

        if (count($nonEmpty) === 0) {
            throw ValidationException::withMessages([
                'excel_file' => 'The uploaded spreadsheet appears to be empty.',
            ]);
        }

        // Trim trailing empty cells on each row while counting true cell width
        $trimRowRight = function (array $row): array {
            $last = count($row) - 1;
            while ($last >= 0 && trim((string) $row[$last]) === '') {
                $last--;
            }
            return array_slice($row, 0, $last + 1);
        };

        $firstTrimmed = $trimRowRight($nonEmpty[0]);
        $firstRow = array_map(fn ($c) => strtolower(trim((string) $c)), $firstTrimmed);
        $hasHeader = false;
        foreach ($firstRow as $hCell) {
            if (preg_match('/cost\s*cent|account\s*head|head\s*code|original\s*budget|released|detail\s*object/i', $hCell)) {
                $hasHeader = true;
                break;
            }
        }

        $colMap = $hasHeader ? $this->mapHeaderColumns($firstRow) : [];
        $startIdx = $hasHeader ? 1 : 0;

        if (in_array($schemaContext, ['bulk_locked_dept', 'dept_quarterly'], true)) {
            if ($hasHeader && (isset($colMap['cost_center']) || isset($colMap['department_name']) || count($firstTrimmed) !== 8)) {
                throw ValidationException::withMessages([
                    'excel_file' => 'Column mismatch: Target department is locked, so uploaded Excel must NOT include Cost Center or Department Name. Expected strictly 8 columns: Year, Quarter, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance.',
                ]);
            }
        } elseif ($schemaContext === 'bulk_all_depts') {
            if ($hasHeader && (count($firstTrimmed) !== 10 || !isset($colMap['year'], $colMap['quarter'], $colMap['cost_center'], $colMap['department_name'], $colMap['account_head'], $colMap['head_description'], $colMap['original_budget'], $colMap['released_budget']))) {
                throw ValidationException::withMessages([
                    'excel_file' => 'Column mismatch: All-Departments import expects strictly 10 columns matching the table (Year, Quarter, Cost Center, Department Name, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance).',
                ]);
            }
        } elseif ($hasHeader && (count($firstTrimmed) < 9 || count($firstTrimmed) > 10 || !isset($colMap['account_head'], $colMap['original_budget'], $colMap['released_budget']))) {
            throw ValidationException::withMessages([
                'excel_file' => 'Column mismatch: Expected 9 columns (or 10 with Department Name) matching the table schema.',
            ]);
        }

        $parsedRows = [];
        $ignoredTotals = 0;

        for ($i = $startIdx; $i < count($nonEmpty); $i++) {
            $cols = $nonEmpty[$i];
            $trimmedCols = $trimRowRight($cols);
            $colWidth = count($trimmedCols);
            $joined = strtolower(implode(' ', array_slice($cols, 0, 6)));
            $isEightColLocked = in_array($schemaContext, ['bulk_locked_dept', 'dept_quarterly'], true);
            $ccVal = trim((string) ($cols[$colMap['cost_center'] ?? 2] ?? ''));
            $headVal = trim((string) ($cols[$colMap['account_head'] ?? ($isEightColLocked ? 2 : 4)] ?? ''));
            if (preg_match('/\b(total|grand total|sub total)\b/', $joined) && ($ccVal === '' || $headVal === '')) {
                $ignoredTotals++;
                continue;
            }

            if ($isEightColLocked) {
                if (!$lockedDepartment) {
                    throw ValidationException::withMessages([
                        'excel_file' => 'Locked department context missing for 8-column import.',
                    ]);
                }
                if ($colWidth < 7 || $colWidth > 8) {
                    throw ValidationException::withMessages([
                        'excel_file' => "Column mismatch on Excel row " . ($i + 1) . ": Locked department table expects strictly 8 columns (Year, Quarter, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance), found {$colWidth} columns.",
                    ]);
                }

                $yearRaw = trim((string) ($cols[$colMap['year'] ?? 0] ?? ''));
                $yearClean = DepartmentBudgetHeadQuarter::stripFyPrefix($yearRaw);
                $quarterRaw = trim((string) ($cols[$colMap['quarter'] ?? 1] ?? ''));
                $accountHead = strtoupper(trim((string) ($cols[$colMap['account_head'] ?? 2] ?? '')));
                $headDesc = trim((string) ($cols[$colMap['head_description'] ?? 3] ?? ''));
                $origNum = $this->parseNumber($cols[$colMap['original_budget'] ?? 4] ?? null);
                $expNum = $this->parseNumber($cols[$colMap['expenditure'] ?? 5] ?? 0);
                $relNum = $this->parseNumber($cols[$colMap['released_budget'] ?? 6] ?? null);
                $balCol = $cols[$colMap['released_budget_balance'] ?? 7] ?? null;
                $hasExplicitBal = $balCol !== null && trim((string) $balCol) !== '';
                $balNum = $hasExplicitBal ? $this->parseNumber($balCol) : (($relNum !== null && $expNum !== null) ? max(0, $relNum - $expNum) : null);

                if (!preg_match('/\d{4}/', $yearClean) || DepartmentBudgetHeadQuarter::normalizeQuarterNumber($quarterRaw) === null || $accountHead === '' || $headDesc === '' || preg_match('/^[\d,\.\s\-]+$/', $headDesc) || $origNum === null || $expNum === null || $relNum === null || ($hasExplicitBal && $balNum === null)) {
                    throw ValidationException::withMessages([
                        'excel_file' => "Column alignment mismatch on Excel row " . ($i + 1) . ": Values do not match the 8-column locked table (Year, Quarter, Account Head, Head Description, Original Budget, Expenditure, Released Budget, Released Budget Balance).",
                    ]);
                }

                $parsedRows[] = [
                    'year' => $yearClean,
                    'quarter' => $quarterRaw,
                    'cost_center' => strtoupper(trim((string) $lockedDepartment->code)),
                    'department_name' => trim((string) $lockedDepartment->name),
                    'account_head' => $accountHead,
                    'head_description' => $headDesc,
                    'original_budget' => (float) $origNum,
                    'expenditure' => (float) $expNum,
                    'released_budget' => (float) $relNum,
                    'released_budget_balance' => (float) ($balNum ?? 0),
                    'has_explicit_balance' => $hasExplicitBal,
                    '_raw_invalid_num' => false,
                    '_raw_col_count' => 8,
                ];
                continue;
            }

            $expectedMinWidth = $schemaContext === 'bulk_all_depts' ? 9 : 8;
            if ($colWidth < $expectedMinWidth || $colWidth > 10) {
                throw ValidationException::withMessages([
                    'excel_file' => "Column mismatch on Excel row " . ($i + 1) . ": Expected table schema columns (found {$colWidth} columns).",
                ]);
            }

            $isNineColNoDept = ($schemaContext !== 'bulk_all_depts') && !isset($colMap['department_name']) && $colWidth === 9;
            if ($isNineColNoDept) {
                $yearRaw = trim((string) ($cols[0] ?? ''));
                $yearClean = DepartmentBudgetHeadQuarter::stripFyPrefix($yearRaw);
                $quarterRaw = trim((string) ($cols[1] ?? ''));
                $costCenter = $lockedDepartment ? strtoupper(trim((string) $lockedDepartment->code)) : strtoupper(trim((string) ($cols[2] ?? '')));
                $deptName = $lockedDepartment ? trim((string) $lockedDepartment->name) : '';
                $accountHead = strtoupper(trim((string) ($cols[3] ?? '')));
                $headDesc = trim((string) ($cols[4] ?? ''));
                $origNum = $this->parseNumber($cols[5] ?? null);
                $expNum = $this->parseNumber($cols[6] ?? 0);
                $relNum = $this->parseNumber($cols[7] ?? null);
                $rawBalCell = $cols[8] ?? null;
                $hasExplicitBal = $rawBalCell !== null && trim((string) $rawBalCell) !== '';
                $balNum = $hasExplicitBal ? $this->parseNumber($rawBalCell) : ($relNum !== null && $expNum !== null ? max(0, $relNum - $expNum) : null);

                $parsedRows[] = [
                    'year' => $yearClean ?: $defaultYear,
                    'quarter' => $quarterRaw !== '' ? $quarterRaw : $defaultQuarter,
                    'cost_center' => $costCenter,
                    'department_name' => $deptName,
                    'account_head' => $accountHead,
                    'head_description' => $headDesc,
                    'original_budget' => $origNum ?? 0,
                    'expenditure' => $expNum ?? 0,
                    'released_budget' => $relNum ?? 0,
                    'released_budget_balance' => $balNum ?? 0,
                    'has_explicit_balance' => $hasExplicitBal,
                    '_raw_invalid_num' => ($origNum === null || $expNum === null || $relNum === null || ($hasExplicitBal && $balNum === null)),
                    '_raw_col_count' => 9,
                ];
                continue;
            }

            $yearRaw = trim((string) ($cols[$colMap['year'] ?? 0] ?? $defaultYear));
            $yearClean = DepartmentBudgetHeadQuarter::stripFyPrefix($yearRaw) ?: $defaultYear;
            $quarterRaw = trim((string) ($cols[$colMap['quarter'] ?? 1] ?? $defaultQuarter));
            $costCenter = $lockedDepartment ? strtoupper(trim((string) $lockedDepartment->code)) : strtoupper(trim((string) ($cols[$colMap['cost_center'] ?? 2] ?? '')));
            $deptName = $lockedDepartment ? trim((string) $lockedDepartment->name) : trim((string) ($cols[$colMap['department_name'] ?? 3] ?? ''));
            $accountHead = strtoupper(trim((string) ($cols[$colMap['account_head'] ?? 4] ?? '')));
            $headDesc = trim((string) ($cols[$colMap['head_description'] ?? 5] ?? ''));

            $origNum = $this->parseNumber($cols[$colMap['original_budget'] ?? 6] ?? 0);
            $expNum = $this->parseNumber($cols[$colMap['expenditure'] ?? 7] ?? 0);
            $relNum = $this->parseNumber($cols[$colMap['released_budget'] ?? 8] ?? 0);

            $balIdx = $colMap['released_budget_balance'] ?? 9;
            $rawBalCell = $cols[$balIdx] ?? null;
            $hasExplicitBal = $rawBalCell !== null && trim((string) $rawBalCell) !== '';
            $balNum = $hasExplicitBal
                ? $this->parseNumber($rawBalCell)
                : ($relNum !== null && $expNum !== null ? max(0, $relNum - $expNum) : null);

            if (preg_match('/^[\d,\.\s\-]+$/', $headDesc)) {
                throw ValidationException::withMessages([
                    'excel_file' => "Column alignment mismatch on Excel row " . ($i + 1) . ": Head Description contains numeric value '{$headDesc}'. Check column structure.",
                ]);
            }

            $parsedRows[] = [
                'year' => $yearClean,
                'quarter' => $quarterRaw !== '' ? $quarterRaw : $defaultQuarter,
                'cost_center' => $costCenter,
                'department_name' => $deptName,
                'account_head' => $accountHead,
                'head_description' => $headDesc,
                'original_budget' => $origNum ?? 0,
                'expenditure' => $expNum ?? 0,
                'released_budget' => $relNum ?? 0,
                'released_budget_balance' => $balNum ?? 0,
                'has_explicit_balance' => $hasExplicitBal,
                '_raw_invalid_num' => ($origNum === null || $expNum === null || $relNum === null || ($hasExplicitBal && $balNum === null)),
                '_raw_col_count' => 10,
            ];
        }

        return [
            'rows' => $parsedRows,
            'ignored_totals' => $ignoredTotals,
        ];
    }

    private function mapHeaderColumns(array $headers): array
    {
        $map = [];
        foreach ($headers as $idx => $h) {
            if (!isset($map['year']) && preg_match('/^(financial\s*)?year$|\bfy\b/i', $h)) {
                $map['year'] = $idx;
            } elseif (!isset($map['quarter']) && str_contains($h, 'quarter')) {
                $map['quarter'] = $idx;
            } elseif (!isset($map['cost_center']) && preg_match('/cost\s*cent|dept.*code/i', $h)) {
                $map['cost_center'] = $idx;
            } elseif (!isset($map['department_name']) && preg_match('/department(\s*name)?/i', $h)) {
                $map['department_name'] = $idx;
            } elseif (!isset($map['account_head']) && preg_match('/account\s*head|head\s*code|object\s*code/i', $h)) {
                $map['account_head'] = $idx;
            } elseif (!isset($map['head_description']) && preg_match('/head\s*desc|detail\s*object|object\s*desc|description/i', $h)) {
                $map['head_description'] = $idx;
            } elseif (!isset($map['original_budget']) && str_contains($h, 'original')) {
                $map['original_budget'] = $idx;
            } elseif (!isset($map['expenditure']) && str_contains($h, 'expend')) {
                $map['expenditure'] = $idx;
            } elseif (!isset($map['released_budget_balance']) && str_contains($h, 'balance')) {
                $map['released_budget_balance'] = $idx;
            } elseif (!isset($map['released_budget']) && str_contains($h, 'releas')) {
                $map['released_budget'] = $idx;
            }
        }
        return $map;
    }

    private function parseNumber(mixed $val): ?float
    {
        if ($val === null) {
            return 0.0;
        }
        $clean = trim(str_ireplace(['PKR', 'RS.', 'RS', ','], '', (string) $val));
        if ($clean === '' || $clean === '-') {
            return 0.0;
        }
        return is_numeric($clean) ? (float) $clean : null;
    }

    private function readDelimitedMatrix(string $path, string $delimiter): array
    {
        $rows = [];
        $handle = fopen($path, 'rb');
        if ($handle === false) {
            return $rows;
        }
        $firstLine = fgets($handle);
        if ($firstLine !== false) {
            // Auto-detect tab vs semicolon vs comma delimiter cleanly
            if (substr_count($firstLine, "\t") >= 3) {
                $delimiter = "\t";
            } elseif (substr_count($firstLine, ';') >= 3 && substr_count($firstLine, ',') < 3) {
                $delimiter = ';';
            }
            rewind($handle);
        }
        while (($data = fgetcsv($handle, 0, $delimiter)) !== false) {
            if (!empty($data[0])) {
                $data[0] = ltrim((string) $data[0], "\xEF\xBB\xBF");
            }
            $rows[] = $data;
        }
        fclose($handle);
        return $rows;
    }

    private function readXlsxMatrix(string $path): array
    {
        $zip = new ZipArchive();
        if ($zip->open($path) !== true) {
            throw ValidationException::withMessages([
                'excel_file' => 'Unable to open .xlsx file. Please verify it is a valid Excel workbook.',
            ]);
        }

        // 1. Read shared strings table
        $sharedStrings = [];
        $ssXmlStr = $zip->getFromName('xl/sharedStrings.xml');
        if ($ssXmlStr !== false) {
            $ssXml = @simplexml_load_string($ssXmlStr);
            if ($ssXml) {
                $ssXml->registerXPathNamespace('m', 'http://schemas.openxmlformats.org/spreadsheetml/2006/main');
                foreach ($ssXml->si as $si) {
                    if (isset($si->t)) {
                        $sharedStrings[] = (string) $si->t;
                    } else {
                        $buf = '';
                        foreach ($si->r as $r) {
                            $buf .= (string) ($r->t ?? '');
                        }
                        $sharedStrings[] = $buf;
                    }
                }
            }
        }

        // 2. Find first worksheet XML path
        $sheetXmlStr = $zip->getFromName('xl/worksheets/sheet1.xml');
        if ($sheetXmlStr === false) {
            for ($i = 0; $i < $zip->numFiles; $i++) {
                $name = $zip->getNameIndex($i);
                if (preg_match('#^xl/worksheets/sheet\d+\.xml$#i', $name)) {
                    $sheetXmlStr = $zip->getFromName($name);
                    break;
                }
            }
        }
        $zip->close();

        if ($sheetXmlStr === false) {
            throw ValidationException::withMessages([
                'excel_file' => 'No worksheet found inside uploaded Excel workbook.',
            ]);
        }

        $xml = @simplexml_load_string($sheetXmlStr);
        if (!$xml) {
            throw ValidationException::withMessages([
                'excel_file' => 'Malformed Excel worksheet XML.',
            ]);
        }

        $matrix = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowVals = [];
            foreach ($rowNode->c as $cell) {
                $ref = (string) ($cell['r'] ?? '');
                $colIdx = $this->colRefToIndex($ref);
                if ($colIdx === null) {
                    $colIdx = count($rowVals);
                }
                while (count($rowVals) < $colIdx) {
                    $rowVals[] = '';
                }

                $type = (string) ($cell['t'] ?? '');
                $val = '';
                if ($type === 's') {
                    $idx = (int) ($cell->v ?? 0);
                    $val = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    if (isset($cell->is->t)) {
                        $val = (string) $cell->is->t;
                    } else {
                        foreach ($cell->is->r as $r) {
                            $val .= (string) ($r->t ?? '');
                        }
                    }
                } else {
                    $val = (string) ($cell->v ?? '');
                }
                $rowVals[$colIdx] = $val;
            }
            $matrix[] = $rowVals;
        }

        return $matrix;
    }

    private function colRefToIndex(string $ref): ?int
    {
        if (!preg_match('/^([A-Z]+)\d+$/i', $ref, $m)) {
            return null;
        }
        $letters = strtoupper($m[1]);
        $index = 0;
        for ($i = 0; $i < strlen($letters); $i++) {
            $index = $index * 26 + (ord($letters[$i]) - ord('A') + 1);
        }
        return $index - 1;
    }
}
