<?php

namespace App\Services;

use App\Models\Bill;
use App\Models\Cheque;
use App\Models\ChequeAgprEntry;
use App\Models\Department;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ChequeReconciliationService
{
    public const TAX_MODE_WITHOUT_TAX = 'without_tax';
    public const TAX_MODE_GST_18_20 = 'gst_18_20';
    public const TAX_MODE_GST_18_80 = 'gst_18_80';
    public const TAX_MODE_GST_18_100 = 'gst_18_100';
    public const TAX_MODE_GST_18 = 'gst_18_20'; // Backward-compatible alias for 18% GST (20% AGPR)
    public const TAX_MODE_SST_15_20 = 'sst_15_20';
    public const TAX_MODE_SST_15_80 = 'sst_15_80';
    public const TAX_MODE_SST_15_100 = 'sst_15_100';

    /**
     * Half-up whole-rupee rounding (.50 and above rounds up +1 PKR, below .50 stays floor).
     */
    public static function roundRupee(float $val): float
    {
        return (float) round($val, 0, PHP_ROUND_HALF_UP);
    }

    /**
     * Normalize stored or legacy tax_mode values onto canonical 6+1 formula keys.
     */
    public static function normalizeTaxMode(?string $mode): string
    {
        return match (trim((string) $mode)) {
            'gst_18', 'gst_18_20' => self::TAX_MODE_GST_18_20,
            'gst_18_80' => self::TAX_MODE_GST_18_80,
            'gst_18_100' => self::TAX_MODE_GST_18_100,
            'sst_15_20' => self::TAX_MODE_SST_15_20,
            'sst_15_80' => self::TAX_MODE_SST_15_80,
            'sst_15_100' => self::TAX_MODE_SST_15_100,
            default => self::TAX_MODE_WITHOUT_TAX,
        };
    }

    /**
     * Ordered list of all 6 Tax Formulas + No Tax / POL mode.
     */
    public static function allFormulaModes(): array
    {
        return [
            self::TAX_MODE_WITHOUT_TAX,
            self::TAX_MODE_GST_18_20,
            self::TAX_MODE_GST_18_80,
            self::TAX_MODE_GST_18_100,
            self::TAX_MODE_SST_15_20,
            self::TAX_MODE_SST_15_80,
            self::TAX_MODE_SST_15_100,
        ];
    }

    /**
     * Normalize Cost Center strings for resilient matching (e.g. "KA-1453" === "KA1453").
     */
    public static function normalizeCostCenter(?string $cc): string
    {
        return strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $cc) ?? '');
    }

    /**
     * Format cost center cleanly while preserving user's hyphenated/alphanumeric form.
     */
    public static function cleanCostCenter(?string $cc): string
    {
        return strtoupper(trim((string) $cc));
    }

    /**
     * Normalize company name for cross-source matching
     * (e.g., "AL-MADINA ENTERPRISES" matches "Al Madina Enterprises",
     *  "Al-Mehran Gasoline" matches "Al-Mehran Gasoline & Petroleum Service").
     */
    public static function normalizeCompanyKey(?string $name): string
    {
        $s = mb_strtolower(trim((string) $name));
        $s = preg_replace('/[^a-z0-9\s]/', ' ', $s);
        $tokens = preg_split('/\s+/', trim($s)) ?: [];
        $stopWords = ['enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'and', 'co', 'company', 'pvt', 'ltd'];
        $filtered = array_values(array_filter($tokens, fn ($t) => $t !== '' && !in_array($t, $stopWords, true)));
        if (empty($filtered)) {
            $filtered = $tokens;
        }
        return implode('', $filtered);
    }

    public static function companiesLikelyMatch(?string $a, ?string $b): bool
    {
        $ka = self::normalizeCompanyKey($a);
        $kb = self::normalizeCompanyKey($b);
        if ($ka === '' || $kb === '') {
            return true; // Allow match if one side lacks company name
        }
        return $ka === $kb || str_contains($ka, $kb) || str_contains($kb, $ka);
    }

    /**
     * Effective total Bill Amount on a Bill model (handles Dual Tax net_amount + fallback gross+gst), half-up whole rupees.
     */
    public static function effectiveBillAmount(Bill $bill): float
    {
        $net = self::roundRupee((float) ($bill->net_amount ?? 0));
        if ($net > 0) {
            return $net;
        }
        $gross = (float) ($bill->gross_amount ?? 0);
        $gst = (float) ($bill->gst_amount ?? 0);
        return self::roundRupee($gross + $gst);
    }

    /**
     * Forward Excel formula: given Bill Amount and any of the 6+1 Tax Modes, return Expected Cheque Amount (whole rupees).
     */
    public static function expectedChequeForMode(float $billAmount, string $taxMode): float
    {
        $bill = max(0.0, self::roundRupee($billAmount));
        $mode = self::normalizeTaxMode($taxMode);
        return match ($mode) {
            self::TAX_MODE_GST_18_20 => self::roundRupee($bill - (($bill / 1.18) * 0.18 * 0.20) - ($bill * 0.055)),
            self::TAX_MODE_GST_18_80 => self::roundRupee($bill - (($bill / 1.18) * 0.18 * 0.80) - ($bill * 0.055)),
            self::TAX_MODE_GST_18_100 => self::roundRupee($bill - (($bill / 1.18) * 0.18) - ($bill * 0.055)),
            self::TAX_MODE_SST_15_20 => self::roundRupee($bill - (($bill / 1.15) * 0.15 * 0.20) - ($bill * 0.15)),
            self::TAX_MODE_SST_15_80 => self::roundRupee($bill - (($bill / 1.15) * 0.15 * 0.80) - ($bill * 0.15)),
            self::TAX_MODE_SST_15_100 => self::roundRupee($bill - (($bill / 1.15) * 0.15) - ($bill * 0.15)),
            default => $bill,
        };
    }

    /**
     * Reverse Excel estimator: infer Bill Amount from Cheque Amount + AGPR Status when no Bill Amount is given.
     */
    public static function inferFromChequeAndStatus(float $chequeAmount, ?string $agprStatus = null): array
    {
        $chq = max(0.0, self::roundRupee($chequeAmount));
        $st = mb_strtolower(trim((string) $agprStatus));

        if (str_contains($st, 'purchas') || str_contains($st, 'gst') || str_contains($st, '18')) {
            $mode = str_contains($st, '100')
                ? self::TAX_MODE_GST_18_100
                : (str_contains($st, '80') ? self::TAX_MODE_GST_18_80 : self::TAX_MODE_GST_18_20);
            $factor = match ($mode) {
                self::TAX_MODE_GST_18_100 => 1.0 - (0.18 / 1.18) - 0.055,
                self::TAX_MODE_GST_18_80 => 1.0 - ((0.18 / 1.18) * 0.80) - 0.055,
                default => 1.0 - ((0.18 / 1.18) * 0.20) - 0.055,
            };
            return [
                'tax_mode' => $mode,
                'bill_amount' => $chq > 0 ? self::roundRupee($chq / $factor) : 0.0,
            ];
        }

        if (str_contains($st, 'repair') || str_contains($st, 'sst') || str_contains($st, '15')) {
            $mode = str_contains($st, '100')
                ? self::TAX_MODE_SST_15_100
                : (str_contains($st, '80') ? self::TAX_MODE_SST_15_80 : self::TAX_MODE_SST_15_20);
            $factor = match ($mode) {
                self::TAX_MODE_SST_15_100 => 1.0 - (0.15 / 1.15) - 0.15,
                self::TAX_MODE_SST_15_80 => 1.0 - ((0.15 / 1.15) * 0.80) - 0.15,
                default => 1.0 - ((0.15 / 1.15) * 0.20) - 0.15,
            };
            return [
                'tax_mode' => $mode,
                'bill_amount' => $chq > 0 ? self::roundRupee($chq / $factor) : 0.0,
            ];
        }

        return [
            'tax_mode' => self::TAX_MODE_WITHOUT_TAX,
            'bill_amount' => $chq,
        ];
    }

    /**
     * Compute COMPLETE Sheet-1 (Department Copy + AGPR Split) AND Sheet-2 (Office Record)
     * numbers across all 6+1 AGPR Tax Formulas with half-up whole-rupee rounding.
     */
    public static function calculateRowFormulas(
        float $chequeAmount,
        float $billAmount,
        string $taxMode = self::TAX_MODE_WITHOUT_TAX,
        array $rates = []
    ): array {
        $taxMode = self::normalizeTaxMode($taxMode);
        $cheque = max(0.0, self::roundRupee($chequeAmount));
        $bill = max(0.0, self::roundRupee($billAmount));

        $agprCommRate = isset($rates['agpr_comm_rate']) ? (float) $rates['agpr_comm_rate'] : 5.0;
        $deptCommRate = isset($rates['dept_comm_rate']) ? (float) $rates['dept_comm_rate'] : 2.0;
        $contractorCommRate = isset($rates['contractor_comm_rate']) ? (float) $rates['contractor_comm_rate'] : 3.0;
        $vendorDeptCommRate = isset($rates['vendor_dept_comm_rate'])
            ? (float) $rates['vendor_dept_comm_rate']
            : ($agprCommRate + $deptCommRate + $contractorCommRate); // default 10%

        $otherCommRate = isset($rates['other_comm_rate']) ? (float) $rates['other_comm_rate'] : 5.0;
        $vendorCommRate = isset($rates['vendor_comm_rate']) ? (float) $rates['vendor_comm_rate'] : 4.0;
        $aoCommRate = isset($rates['ao_comm_rate']) ? (float) $rates['ao_comm_rate'] : 1.0;

        $gst18 = 0.0;
        $itax55 = 0.0;
        $sst15 = 0.0;
        $itax15 = 0.0;
        $agprGst = 0.0;
        $agprItax55 = 0.0;
        $gstDiff = 0.0;
        $agprSstDed = 0.0;
        $agprItax15 = 0.0;
        $sstDiff = 0.0;
        $sstDeductionMode = '20';

        if (in_array($taxMode, [self::TAX_MODE_GST_18_20, self::TAX_MODE_GST_18_80, self::TAX_MODE_GST_18_100], true) && $bill > 0) {
            $gst18 = self::roundRupee(($bill / 1.18) * 0.18);
            $itax55 = self::roundRupee($bill * 0.055);
            if ($taxMode === self::TAX_MODE_GST_18_100) {
                $agprGst = $gst18;
                $sstDeductionMode = '100';
            } elseif ($taxMode === self::TAX_MODE_GST_18_80) {
                $agprGst = self::roundRupee($gst18 * 0.80);
                $sstDeductionMode = '80';
            } else {
                $agprGst = self::roundRupee($gst18 * 0.20);
                $sstDeductionMode = '20';
            }
            $agprItax55 = $itax55;
            $gstDiff = self::roundRupee($gst18 - $agprGst);
        } elseif (in_array($taxMode, [self::TAX_MODE_SST_15_20, self::TAX_MODE_SST_15_80, self::TAX_MODE_SST_15_100], true) && $bill > 0) {
            $sst15 = self::roundRupee(($bill / 1.15) * 0.15);
            $itax15 = self::roundRupee($bill * 0.15);
            if ($taxMode === self::TAX_MODE_SST_15_100) {
                $agprSstDed = $sst15;
                $sstDeductionMode = '100';
            } elseif ($taxMode === self::TAX_MODE_SST_15_80) {
                $agprSstDed = self::roundRupee($sst15 * 0.80);
                $sstDeductionMode = '80';
            } else {
                $agprSstDed = self::roundRupee($sst15 * 0.20);
                $sstDeductionMode = '20';
            }
            $agprItax15 = $itax15;
            $sstDiff = self::roundRupee($sst15 - $agprSstDed);
        }

        // Commissions on Sheet-1 (Excel cols M, Z, AA, AB) — half-up whole rupees
        $agprCommission = self::roundRupee($cheque * ($agprCommRate / 100.0));
        $deptCommission = self::roundRupee($cheque * ($deptCommRate / 100.0));
        $contractorCommission = self::roundRupee($cheque * ($contractorCommRate / 100.0));
        $xyzCommission = self::roundRupee($cheque * ($vendorDeptCommRate / 100.0));

        $totalDeduction = self::roundRupee($gst18 + $itax55 + $sst15 + $itax15 + $xyzCommission);
        $amountToPaidDepartment = self::roundRupee($bill - $totalDeduction);

        // Commissions & Profit on Sheet-2 (half-up whole rupees)
        $otherCommission = self::roundRupee($cheque * ($otherCommRate / 100.0));
        $vendorCommissionS2 = self::roundRupee($bill * ($vendorCommRate / 100.0));
        $aoCommission = self::roundRupee($cheque * ($aoCommRate / 100.0));
        $vendorTotalProfit = self::roundRupee($sstDiff + $gstDiff + $vendorCommissionS2);

        return [
            'tax_mode' => $taxMode,
            'sst_deduction_mode' => $sstDeductionMode,
            'cheque_amount' => $cheque,
            'bill_amount' => $bill,
            'expected_cheque' => $bill > 0 ? self::expectedChequeForMode($bill, $taxMode) : $cheque,
            // Sheet 1 left
            'gst_amount' => $gst18,
            'itax_5_5_amount' => $itax55,
            'sst_amount' => $sst15,
            'itax_15_amount' => $itax15,
            'itax_amount' => self::roundRupee($itax55 + $itax15),
            'xyz_commission' => $xyzCommission,
            'total_deduction' => $totalDeduction,
            'amount_to_paid_department' => $amountToPaidDepartment,
            // Sheet 1 right AGPR verification split
            'agpr_purchased_gst' => $agprGst,
            'agpr_purchased_itax' => $agprItax55,
            'vendor_gst_difference' => $gstDiff,
            'agpr_repaired_sst' => $agprSstDed,
            'agpr_repaired_itax' => $agprItax15,
            'sst_difference' => $sstDiff,
            'agpr_commission' => $agprCommission,
            'dept_commission' => $deptCommission,
            'contractor_commission' => $contractorCommission,
            // Sheet 2 Office Record
            'other_commission' => $otherCommission,
            'our_commission' => $vendorCommissionS2,
            'ao_commission' => $aoCommission,
            'vendor_profit' => $vendorTotalProfit,
            // Rates
            'vendor_dept_comm_rate' => $vendorDeptCommRate,
            'agpr_comm_rate' => $agprCommRate,
            'dept_comm_rate' => $deptCommRate,
            'contractor_comm_rate' => $contractorCommRate,
            'other_comm_rate' => $otherCommRate,
            'vendor_comm_rate' => $vendorCommRate,
            'ao_comm_rate' => $aoCommRate,
        ];
    }

    /**
     * Resolve Department from Cost Center string or Department Name.
     */
    public static function resolveDepartment(?string $costCenter, ?string $deptName, ?Collection $departments = null): ?Department
    {
        $depts = $departments ?? Department::all();
        $normCc = self::normalizeCostCenter($costCenter);
        $rawCc = mb_strtolower(trim((string) $costCenter));
        $rawName = mb_strtolower(trim((string) $deptName));

        if ($normCc !== '') {
            foreach ($depts as $d) {
                if (self::normalizeCostCenter($d->code) === $normCc) {
                    return $d;
                }
                if (self::normalizeCostCenter($d->cost_center_description) === $normCc) {
                    return $d;
                }
            }
            if ($rawCc !== '') {
                foreach ($depts as $d) {
                    if (str_contains(mb_strtolower((string) $d->code), $rawCc)
                        || str_contains(mb_strtolower((string) $d->cost_center_description), $rawCc)) {
                        return $d;
                    }
                }
            }
        }

        if ($rawName !== '') {
            foreach ($depts as $d) {
                $dn = mb_strtolower(trim((string) $d->name));
                if ($dn === $rawName || ($dn !== '' && (str_contains($dn, $rawName) || str_contains($rawName, $dn)))) {
                    return $d;
                }
            }
        }

        return null;
    }

    /**
     * Reconcile a Department's AGPR Cheques against the Department's Bills using exact Excel reverse-tax formulas.
     *
     * Returns:
     *  - 'cheque_rows': Enriched rows ready for Sheet-1 & Sheet-2 with matched bill info
     *  - 'bills_status': All department bills flagged as 'cleared' | 'matched' | 'pending'
     *  - 'pending_bills': Only unpaid/unmatched bills belonging to this department
     *  - 'cleared_bills': Bills already settled in DB batches or matched to AGPR cheques
     */
    public static function reconcileDepartment(?int $departmentId, ?string $costCenter = null, ?string $departmentName = null): array
    {
        $normCc = self::normalizeCostCenter($costCenter);

        // 1. Fetch AGPR pending/matched entries for this Department / Cost Centre
        $agprQuery = ChequeAgprEntry::with('matchedBill')
            ->where('reconciliation_status', '!=', 'reconciled');

        if ($departmentId || $normCc !== '') {
            $agprQuery->where(function ($q) use ($departmentId, $costCenter, $normCc, $departmentName) {
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                }
                if ($costCenter !== null && trim($costCenter) !== '') {
                    $q->orWhere('cost_center', trim($costCenter))
                      ->orWhere('cost_center', $normCc);
                }
                if ($departmentName !== null && trim($departmentName) !== '') {
                    $q->orWhere('department_name', trim($departmentName));
                }
            });
        } else {
            return [
                'cheque_rows' => [],
                'bills_status' => [],
                'pending_bills' => [],
                'cleared_bills' => [],
            ];
        }

        $agprEntries = $agprQuery->orderBy('cheque_date')->orderBy('id')->get();
        // Filter precisely with normalized CC check if departmentId is null
        if (!$departmentId && $normCc !== '') {
            $agprEntries = $agprEntries->filter(function ($e) use ($normCc, $departmentName) {
                if (self::normalizeCostCenter($e->cost_center) === $normCc) {
                    return true;
                }
                return $departmentName && mb_strtolower(trim((string) $e->department_name)) === mb_strtolower(trim($departmentName));
            })->values();
        }

        // 2. Fetch Department Bills
        $billsQuery = Bill::with(['company', 'department']);
        $billsQuery->where(function ($q) use ($departmentId, $costCenter) {
            $hasClause = false;
            if ($departmentId) {
                $q->where('department_id', $departmentId);
                $hasClause = true;
            }
            if ($costCenter !== null && trim($costCenter) !== '') {
                $method = $hasClause ? 'orWhere' : 'where';
                $q->{$method}('cost_center', trim($costCenter));
            }
        });
        $allDeptBills = $billsQuery->orderByDesc('invoice_date')->orderByDesc('id')->get();

        // Check bills already cleared in existing Cheque records
        $alreadySettledBillIds = Cheque::whereNotNull('bill_id')
            ->whereIn('bill_id', $allDeptBills->pluck('id'))
            ->pluck('bill_id')
            ->unique()
            ->flip()
            ->all();

        $openBills = $allDeptBills->filter(function ($b) use ($alreadySettledBillIds) {
            return !isset($alreadySettledBillIds[$b->id]) && $b->status !== 'paid';
        })->values();

        // 3. Score candidate matches (AGPR entry <-> Open Bill)
        $candidates = [];
        $usedEntryIds = [];
        $usedBillIds = [];
        $entryMatchMap = [];

        // Respect already pinned matched_bill_id on AGPR entries first
        foreach ($agprEntries as $entry) {
            if ($entry->matched_bill_id && ($pinned = $allDeptBills->firstWhere('id', $entry->matched_bill_id))) {
                $billAmt = self::effectiveBillAmount($pinned);
                $mode = self::pickBestModeForBillAndCheque($pinned, self::roundRupee((float) $entry->cheque_amount), $entry->agpr_status);
                $expected = self::expectedChequeForMode($billAmt, $mode['mode']);
                $entryMatchMap[$entry->id] = [
                    'bill' => $pinned,
                    'tax_mode' => $mode['mode'],
                    'expected_cheque' => $expected,
                    'diff' => self::roundRupee(abs($expected - self::roundRupee((float) $entry->cheque_amount))),
                    'match_source' => 'pinned',
                ];
                $usedEntryIds[$entry->id] = true;
                $usedBillIds[$pinned->id] = true;
            }
        }

        // Compute candidate formula pairs for remaining entries vs open bills across all 6+1 formulas
        foreach ($agprEntries as $entry) {
            if (isset($usedEntryIds[$entry->id])) {
                continue;
            }
            $chqAmt = self::roundRupee((float) $entry->cheque_amount);
            foreach ($openBills as $bill) {
                if (isset($usedBillIds[$bill->id])) {
                    continue;
                }
                if (!self::companiesLikelyMatch($entry->company_name, $bill->company?->company_name)) {
                    continue;
                }

                $billAmt = self::effectiveBillAmount($bill);
                if ($billAmt <= 0) {
                    continue;
                }

                // If AGPR file supplied bill_amount, prefer exact bill amount match too
                $hasExplicitBill = $entry->bill_amount !== null && (float) $entry->bill_amount > 0;
                $best = self::pickBestModeForBillAndCheque($bill, $chqAmt, $entry->agpr_status);
                $diff = $best['diff'];

                // Allow small AGPR tax/stamp variance (~1% clamped Rs 20..100 for aligned tax types; <= Rs 15 if unaligned)
                $alignedTolerance = max(20.0, min(100.0, self::roundRupee($billAmt * 0.01)));
                $tolerance = $best['aligned'] ? $alignedTolerance : 15.0;
                $explicitMatch = $hasExplicitBill && abs(self::roundRupee((float) $entry->bill_amount) - $billAmt) <= $alignedTolerance;

                if ($diff <= $tolerance || $explicitMatch) {
                    $candidates[] = [
                        'entry_id' => $entry->id,
                        'bill' => $bill,
                        'tax_mode' => $best['mode'],
                        'expected_cheque' => $best['expected'],
                        'diff' => $explicitMatch ? 0.0 : $diff,
                        'aligned' => $best['aligned'] ? 1 : 0,
                        'exact_company' => (self::normalizeCompanyKey($entry->company_name) === self::normalizeCompanyKey($bill->company?->company_name)) ? 1 : 0,
                    ];
                }
            }
        }

        usort($candidates, function ($a, $b) {
            if ($a['exact_company'] !== $b['exact_company']) {
                return $b['exact_company'] <=> $a['exact_company'];
            }
            if ($a['aligned'] !== $b['aligned']) {
                return $b['aligned'] <=> $a['aligned'];
            }
            return $a['diff'] <=> $b['diff'];
        });

        foreach ($candidates as $cand) {
            if (isset($usedEntryIds[$cand['entry_id']]) || isset($usedBillIds[$cand['bill']->id])) {
                continue;
            }
            $entryMatchMap[$cand['entry_id']] = [
                'bill' => $cand['bill'],
                'tax_mode' => $cand['tax_mode'],
                'expected_cheque' => $cand['expected_cheque'],
                'diff' => $cand['diff'],
                'match_source' => 'auto_formula',
            ];
            $usedEntryIds[$cand['entry_id']] = true;
            $usedBillIds[$cand['bill']->id] = true;
        }

        // 4. Build enriched Sheet-1 & Sheet-2 rows for each AGPR entry
        $chequeRows = [];
        foreach ($agprEntries as $entry) {
            $match = $entryMatchMap[$entry->id] ?? null;
            $chqAmt = self::roundRupee((float) $entry->cheque_amount);

            if ($match) {
                $bill = $match['bill'];
                $billAmt = self::effectiveBillAmount($bill);
                $taxMode = self::normalizeTaxMode($match['tax_mode']);
                $calc = self::calculateRowFormulas($chqAmt, $billAmt, $taxMode);
                $chequeRows[] = array_merge($calc, [
                    'agpr_entry_id' => $entry->id,
                    'bill_id' => $bill->id,
                    'matched_bill_number' => $bill->bill_number,
                    'cost_center' => $entry->cost_center ?: ($bill->cost_center ?? ''),
                    'department_name' => $entry->department_name ?: ($bill->department?->name ?? ($bill->department_name ?? '')),
                    'company_name' => $bill->company?->company_name ?: $entry->company_name,
                    'token_number' => (string) $entry->token_number,
                    'document_number' => (string) $entry->document_number,
                    'cheque_date' => $entry->cheque_date?->format('Y-m-d') ?? '',
                    'agpr_status' => $entry->agpr_status ?: '',
                    'match_status' => 'matched',
                    'match_diff' => $match['diff'],
                    'match_source' => $match['match_source'],
                ]);
            } else {
                // Unmatched against DB bill: either use entry's bill_amount or reverse-estimate from AGPR status
                $explicitBill = $entry->bill_amount !== null ? self::roundRupee((float) $entry->bill_amount) : 0.0;
                if ($explicitBill > 0) {
                    $inferred = self::inferModeFromKnownPair($explicitBill, $chqAmt, $entry->agpr_status);
                    $taxMode = $inferred;
                    $billAmt = $explicitBill;
                } else {
                    $est = self::inferFromChequeAndStatus($chqAmt, $entry->agpr_status);
                    $taxMode = $est['tax_mode'];
                    $billAmt = $est['bill_amount'];
                }
                $calc = self::calculateRowFormulas($chqAmt, $billAmt, $taxMode);
                $chequeRows[] = array_merge($calc, [
                    'agpr_entry_id' => $entry->id,
                    'bill_id' => null,
                    'matched_bill_number' => null,
                    'cost_center' => (string) ($entry->cost_center ?? ''),
                    'department_name' => (string) ($entry->department_name ?? ''),
                    'company_name' => $entry->company_name,
                    'token_number' => (string) $entry->token_number,
                    'document_number' => (string) $entry->document_number,
                    'cheque_date' => $entry->cheque_date?->format('Y-m-d') ?? '',
                    'agpr_status' => $entry->agpr_status ?: '',
                    'match_status' => $explicitBill > 0 ? 'estimated' : 'unmatched',
                    'match_diff' => null,
                    'match_source' => $explicitBill > 0 ? 'agpr_bill' : 'reverse_estimate',
                ]);
            }
        }

        // 5. Partition Bills into Cleared vs Pending (excluding settled + newly matched bills)
        $billsStatus = [];
        $pendingBills = [];
        $clearedBills = [];

        foreach ($allDeptBills as $bill) {
            $billAmt = self::effectiveBillAmount($bill);
            $isSettledInBatch = isset($alreadySettledBillIds[$bill->id]) || $bill->status === 'paid';
            $isMatchedNow = isset($usedBillIds[$bill->id]);

            $matchedEntry = null;
            if ($isMatchedNow) {
                foreach ($entryMatchMap as $eid => $m) {
                    if ($m['bill']->id === $bill->id) {
                        $matchedEntry = $agprEntries->firstWhere('id', $eid);
                        break;
                    }
                }
            }

            $item = [
                'id' => $bill->id,
                'bill_number' => $bill->bill_number,
                'company_name' => $bill->company?->company_name ?? '-',
                'department_id' => $bill->department_id,
                'department_name' => $bill->department?->name ?? ($bill->department_name ?: ($departmentName ?? '-')),
                'cost_center' => $bill->cost_center ?: ($bill->department?->code ?? '-'),
                'tax_type' => $bill->tax_type ?? 'without_tax',
                'gst_rate' => (float) ($bill->gst_rate ?? 0),
                'gross_amount' => self::roundRupee((float) ($bill->gross_amount ?? 0)),
                'gst_amount' => self::roundRupee((float) ($bill->gst_amount ?? 0)),
                'bill_amount' => $billAmt,
                'expected_cheque_gst18' => self::expectedChequeForMode($billAmt, self::TAX_MODE_GST_18_20),
                'expected_cheque_gst80' => self::expectedChequeForMode($billAmt, self::TAX_MODE_GST_18_80),
                'expected_cheque_gst100' => self::expectedChequeForMode($billAmt, self::TAX_MODE_GST_18_100),
                'expected_cheque_sst20' => self::expectedChequeForMode($billAmt, self::TAX_MODE_SST_15_20),
                'expected_cheque_sst80' => self::expectedChequeForMode($billAmt, self::TAX_MODE_SST_15_80),
                'expected_cheque_sst100' => self::expectedChequeForMode($billAmt, self::TAX_MODE_SST_15_100),
                'invoice_date' => $bill->invoice_date?->format('d-m-Y') ?? ($bill->created_at?->format('d-m-Y') ?? '-'),
                'bill_status' => $bill->status,
                'reconcile_status' => $isSettledInBatch ? 'cleared' : ($isMatchedNow ? 'matched' : 'pending'),
                'matched_document_number' => $matchedEntry?->document_number,
                'matched_token_number' => $matchedEntry?->token_number,
                'matched_cheque_amount' => $matchedEntry ? self::roundRupee((float) $matchedEntry->cheque_amount) : null,
            ];

            $billsStatus[] = $item;
            if ($isSettledInBatch || $isMatchedNow) {
                $clearedBills[] = $item;
            } else {
                $pendingBills[] = $item;
            }
        }

        return [
            'cheque_rows' => $chequeRows,
            'bills_status' => $billsStatus,
            'pending_bills' => $pendingBills,
            'cleared_bills' => $clearedBills,
        ];
    }

    /**
     * Test all 6+1 Excel formulas against a (Bill, Cheque Amount) pair and pick best fit.
     */
    public static function pickBestModeForBillAndCheque(Bill $bill, float $chequeAmount, ?string $agprStatus = null): array
    {
        $billAmt = self::effectiveBillAmount($bill);
        $chequeAmt = self::roundRupee($chequeAmount);
        $modes = self::allFormulaModes();

        $declaredModes = [];
        $rate = (float) ($bill->gst_rate ?? 0);
        if ($bill->tax_type === 'gst_18' || abs($rate - 18) < 0.5) {
            $declaredModes[] = self::TAX_MODE_GST_18_20;
            $declaredModes[] = self::TAX_MODE_GST_18_80;
            $declaredModes[] = self::TAX_MODE_GST_18_100;
        }
        if ($bill->tax_type === 'sst_15' || abs($rate - 15) < 0.5) {
            $declaredModes[] = self::TAX_MODE_SST_15_20;
            $declaredModes[] = self::TAX_MODE_SST_15_80;
            $declaredModes[] = self::TAX_MODE_SST_15_100;
        }
        if (($bill->tax_type === 'without_tax' || empty($bill->tax_type)) && $rate <= 0.0) {
            $declaredModes[] = self::TAX_MODE_WITHOUT_TAX;
        }

        $st = mb_strtolower(trim((string) $agprStatus));
        if (str_contains($st, 'purchas') || str_contains($st, 'gst')) {
            $declaredModes[] = self::TAX_MODE_GST_18_20;
            $declaredModes[] = self::TAX_MODE_GST_18_80;
            $declaredModes[] = self::TAX_MODE_GST_18_100;
        } elseif (str_contains($st, 'repair') || str_contains($st, 'sst')) {
            $declaredModes[] = self::TAX_MODE_SST_15_20;
            $declaredModes[] = self::TAX_MODE_SST_15_80;
            $declaredModes[] = self::TAX_MODE_SST_15_100;
        }

        $best = null;
        foreach ($modes as $m) {
            $expected = self::expectedChequeForMode($billAmt, $m);
            $diff = self::roundRupee(abs($expected - $chequeAmt));
            $aligned = in_array($m, $declaredModes, true);
            $score = $diff - ($aligned ? 0.25 : 0.0);
            if ($best === null || $score < $best['score']) {
                $best = [
                    'mode' => $m,
                    'expected' => $expected,
                    'diff' => $diff,
                    'aligned' => $aligned,
                    'score' => $score,
                ];
            }
        }

        return $best;
    }

    public static function inferModeFromKnownPair(float $billAmount, float $chequeAmount, ?string $agprStatus = null): string
    {
        if ($billAmount <= 0 || $chequeAmount <= 0) {
            return self::inferFromChequeAndStatus($chequeAmount, $agprStatus)['tax_mode'];
        }
        $bill = self::roundRupee($billAmount);
        $chq = self::roundRupee($chequeAmount);
        $modes = self::allFormulaModes();
        $bestMode = self::TAX_MODE_WITHOUT_TAX;
        $bestDiff = PHP_FLOAT_MAX;
        foreach ($modes as $m) {
            $diff = abs(self::expectedChequeForMode($bill, $m) - $chq);
            if ($diff < $bestDiff) {
                $bestDiff = $diff;
                $bestMode = $m;
            }
        }
        return $bestMode;
    }

    /**
     * Collect all Pending Bills (Bills not cleared by any saved ChequeBatch/Cheque and not marked paid).
     */
    public static function getPendingBills(?int $departmentId = null, ?string $costCenter = null, ?string $companyName = null): Collection
    {
        $settledBillIds = Cheque::whereNotNull('bill_id')->pluck('bill_id')->unique()->all();

        $query = Bill::with(['department', 'company'])
            ->where('status', '!=', 'paid')
            ->when(!empty($settledBillIds), fn ($q) => $q->whereNotIn('id', $settledBillIds));

        if ($departmentId) {
            $query->where('department_id', $departmentId);
        } elseif ($costCenter !== null && trim($costCenter) !== '') {
            $cc = trim($costCenter);
            $query->where(function ($q) use ($cc) {
                $q->where('cost_center', $cc)
                  ->orWhereHas('department', fn ($dq) => $dq->where('code', $cc)->orWhere('cost_center_description', $cc));
            });
        }

        $bills = $query->orderByDesc('invoice_date')->orderByDesc('id')->get();
        if ($companyName !== null && trim($companyName) !== '') {
            $targetKey = self::normalizeCompanyKey($companyName);
            $bills = $bills->filter(fn ($b) => self::companiesLikelyMatch($b->company?->company_name, $targetKey))->values();
        }

        return $bills->map(function (Bill $b) {
            $amt = self::effectiveBillAmount($b);
            return [
                'id' => $b->id,
                'bill_number' => $b->bill_number,
                'department_id' => $b->department_id,
                'department_name' => $b->department?->name ?? ($b->department_name ?: '-'),
                'cost_center' => $b->cost_center ?: ($b->department?->code ?? '-'),
                'company_name' => $b->company?->company_name ?? '-',
                'tax_type' => $b->tax_type ?? 'without_tax',
                'gst_rate' => (float) ($b->gst_rate ?? 0),
                'gross_amount' => self::roundRupee((float) ($b->gross_amount ?? 0)),
                'gst_amount' => self::roundRupee((float) ($b->gst_amount ?? 0)),
                'bill_amount' => $amt,
                'invoice_date' => $b->invoice_date?->format('d-m-Y') ?? ($b->created_at?->format('d-m-Y') ?? '-'),
                'status' => $b->status,
            ];
        });
    }
}
