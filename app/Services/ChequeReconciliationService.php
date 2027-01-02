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
        $s = preg_replace('/\bm\s*\/\s*s\b/i', ' ', $s) ?? $s;
        $s = preg_replace('/[^a-z0-9\s]/', ' ', $s);
        $tokens = preg_split('/\s+/', trim($s)) ?: [];
        $stopWords = ['m', 's', 'ms', 'enterprises', 'enterprise', 'traders', 'trader', 'services', 'service', 'petroleum', 'petrolium', 'and', 'co', 'company', 'pvt', 'ltd', 'corporation', 'corp', 'inc'];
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
        if ($ka === $kb || str_contains($ka, $kb) || str_contains($kb, $ka)) {
            return true;
        }
        if (min(strlen($ka), strlen($kb)) >= 6 && levenshtein($ka, $kb) <= 2) {
            return true;
        }
        return false;
    }

    /**
     * Normalize cheque token numbers so leading-zero or whitespace variants match cleanly.
     */
    public static function normalizeTokenKey(?string $token): string
    {
        $t = trim((string) $token);
        if ($t === '' || $t === '-') {
            return '';
        }
        $compact = preg_replace('/\s+/', '', mb_strtolower($t)) ?? '';
        if ($compact !== '' && ctype_digit($compact)) {
            return ltrim($compact, '0') ?: '0';
        }
        return $compact;
    }

    /**
     * Detect duplicate (Vendor + Token #) across database records and within the submitted batch.
     *
     * @param  array<int, array<string, mixed>>  $rows
     * @return array<int, array<string, mixed>>
     */
    public static function findDuplicateVendorTokens(array $rows, array $options = []): array
    {
        $checkDb = $options['check_db'] ?? true;
        $excludeBatchId = isset($options['exclude_batch_id']) ? (int) $options['exclude_batch_id'] : null;
        $allowOwnAgprIds = (bool) ($options['allow_own_agpr_entry_ids'] ?? false);

        $agprByToken = [];
        $chequesByToken = [];

        if ($checkDb) {
            $agprQuery = ChequeAgprEntry::query()
                ->select(['id', 'company_name', 'token_number', 'document_number', 'cheque_batch_id'])
                ->whereNotNull('token_number')
                ->where('token_number', '!=', '')
                ->where('token_number', '!=', '-');
            if ($excludeBatchId) {
                $agprQuery->where(function ($q) use ($excludeBatchId) {
                    $q->whereNull('cheque_batch_id')->orWhere('cheque_batch_id', '!=', $excludeBatchId);
                });
            }
            foreach ($agprQuery->get() as $entry) {
                $tk = self::normalizeTokenKey($entry->token_number);
                if ($tk !== '') {
                    $agprByToken[$tk][] = $entry;
                }
            }

            $chequeQuery = Cheque::query()
                ->select(['id', 'batch_id', 'company_name', 'token_number', 'document_number'])
                ->whereNotNull('token_number')
                ->where('token_number', '!=', '')
                ->where('token_number', '!=', '-');
            if ($excludeBatchId) {
                $chequeQuery->where('batch_id', '!=', $excludeBatchId);
            }
            foreach ($chequeQuery->get() as $chq) {
                $tk = self::normalizeTokenKey($chq->token_number);
                if ($tk !== '') {
                    $chequesByToken[$tk][] = $chq;
                }
            }
        }

        $conflicts = [];
        $seenInInput = [];

        foreach ($rows as $idx => $r) {
            $company = trim((string) ($r['company_name'] ?? ''));
            $rawToken = trim((string) ($r['token_number'] ?? ''));
            $tokKey = self::normalizeTokenKey($rawToken);
            $compKey = self::normalizeCompanyKey($company);

            if ($tokKey === '' || $compKey === '') {
                continue;
            }

            $ownAgprId = $allowOwnAgprIds && !empty($r['agpr_entry_id']) ? (int) $r['agpr_entry_id'] : null;

            foreach ($agprByToken[$tokKey] ?? [] as $existing) {
                if ($ownAgprId && (int) $existing->id === $ownAgprId) {
                    continue;
                }
                if (self::normalizeCompanyKey($existing->company_name) !== '' && self::companiesLikelyMatch($company, $existing->company_name)) {
                    $conflicts[$idx] = [
                        'index' => $idx,
                        'company_name' => $company,
                        'token_number' => $rawToken,
                        'token_key' => $tokKey,
                        'source' => 'agpr_entries',
                        'message' => "Duplicate Token #{$rawToken} for vendor \"{$company}\" — this token already exists in cheque entries.",
                    ];
                    break;
                }
            }

            if (!isset($conflicts[$idx])) {
                foreach ($chequesByToken[$tokKey] ?? [] as $existingChq) {
                    if (self::normalizeCompanyKey($existingChq->company_name) !== '' && self::companiesLikelyMatch($company, $existingChq->company_name)) {
                        $conflicts[$idx] = [
                            'index' => $idx,
                            'company_name' => $company,
                            'token_number' => $rawToken,
                            'token_key' => $tokKey,
                            'source' => 'cheques',
                            'message' => "Duplicate Token #{$rawToken} for vendor \"{$company}\" — this token is already recorded in Cheque Registry.",
                        ];
                        break;
                    }
                }
            }

            if (!isset($conflicts[$idx])) {
                foreach ($seenInInput[$tokKey] ?? [] as $prev) {
                    if (self::companiesLikelyMatch($company, $prev['company_name'])) {
                        $rowHuman = is_int($prev['index']) ? ($prev['index'] + 1) : $prev['index'];
                        $conflicts[$idx] = [
                            'index' => $idx,
                            'company_name' => $company,
                            'token_number' => $rawToken,
                            'token_key' => $tokKey,
                            'source' => 'batch',
                            'message' => "Duplicate Token #{$rawToken} for vendor \"{$company}\" (repeated in same sheet as Row #{$rowHuman}).",
                        ];
                        break;
                    }
                }
            }

            $seenInInput[$tokKey][] = [
                'index' => $idx,
                'company_name' => $company,
            ];
        }

        return $conflicts;
    }

    /**
     * Normalize department names for punctuation-free matching (e.g. commas, hyphens, PMG).
     */
    public static function normalizeDepartmentKey(?string $name): string
    {
        $s = mb_strtolower(trim((string) $name));
        $s = preg_replace('/\bpmg\b/', 'post master general', $s) ?? $s;
        $s = preg_replace('/[^a-z0-9\s]/', ' ', $s) ?? $s;
        return trim(preg_replace('/\s+/', ' ', $s) ?? '');
    }

    /**
     * Meaningful tokens of a department name (ignoring filler words & circle/city qualifiers).
     */
    public static function departmentCoreTokens(?string $name): array
    {
        $norm = self::normalizeDepartmentKey($name);
        if ($norm === '') {
            return [];
        }
        $stop = ['of', 'the', 'and', 'for', 'at', 'in', 'to', 'dept', 'department', 'office', 'karachi', 'sindh', 'circle', 'metropolitan', 'region', 'govt', 'government'];
        $tokens = preg_split('/\s+/', $norm) ?: [];
        $core = array_values(array_unique(array_filter($tokens, fn ($t) => $t !== '' && !in_array($t, $stop, true))));
        return !empty($core) ? $core : array_values(array_unique(array_filter($tokens)));
    }

    public static function departmentsLikelyMatch(?string $a, ?string $b): bool
    {
        $na = self::normalizeDepartmentKey($a);
        $nb = self::normalizeDepartmentKey($b);
        if ($na === '' || $nb === '') {
            return false;
        }
        if ($na === $nb || str_contains($na, $nb) || str_contains($nb, $na)) {
            return true;
        }
        $ta = self::departmentCoreTokens($a);
        $tb = self::departmentCoreTokens($b);
        if (empty($ta) || empty($tb)) {
            return false;
        }
        $shorter = count($ta) <= count($tb) ? $ta : $tb;
        $longer = count($ta) <= count($tb) ? $tb : $ta;
        if (count($shorter) >= 2 && empty(array_diff($shorter, $longer))) {
            return true;
        }
        return count(array_intersect($ta, $tb)) >= max(2, min(count($ta), count($tb)));
    }

    public static function taxModeLabel(string $mode): string
    {
        return match (self::normalizeTaxMode($mode)) {
            self::TAX_MODE_GST_18_20 => '18% GST (20%)',
            self::TAX_MODE_GST_18_80 => '18% GST (80%)',
            self::TAX_MODE_GST_18_100 => '18% GST (100%)',
            self::TAX_MODE_SST_15_20 => '15% SST (20%)',
            self::TAX_MODE_SST_15_80 => '15% SST (80%)',
            self::TAX_MODE_SST_15_100 => '15% SST (100%)',
            default => 'No Tax / POL',
        };
    }

    /**
     * Authoritative tax family of a Bill (respecting POL no-tax and Dual Tax bills).
     */
    public static function billTaxFamily(Bill $bill): string
    {
        if (!empty($bill->pol_table_type)) {
            return 'without_tax';
        }
        $taxType = strtolower(trim((string) ($bill->tax_type ?? '')));
        $rate = (float) ($bill->gst_rate ?? 0);
        $gstAmt = (float) ($bill->gst_amount ?? 0);
        $net = (float) ($bill->net_amount ?? 0);
        $gross = (float) ($bill->gross_amount ?? 0);
        $hasTaxAmt = $gstAmt > 0.01 || ($gross > 0 && $net > ($gross + 0.5));

        if ($taxType === 'gst_18' || (abs($rate - 18.0) < 0.5 && ($hasTaxAmt || $taxType !== 'without_tax'))) {
            return 'gst';
        }
        if ($taxType === 'sst_15' || (abs($rate - 15.0) < 0.5 && ($hasTaxAmt || $taxType !== 'without_tax'))) {
            return 'sst';
        }
        if ($rate <= 0.0 && !$hasTaxAmt && in_array($taxType, ['without_tax', 'none', ''], true)) {
            return 'without_tax';
        }
        return 'custom';
    }

    /**
     * Extract normalized Account Head key and display label for a Bill.
     * Combined multi-bill payments require bills within the same Vendor & same Head of Account (e.g. Water + Water).
     *
     * @return array{key: string, label: string}
     */
    public static function billAccountHeadInfo(Bill $bill): array
    {
        $code = trim((string) ($bill->head_code ?: ($bill->budgetHead?->head_code ?? '')));
        $headOfAcc = trim((string) ($bill->head_of_account ?? ''));
        $desc = trim((string) ($bill->head_description ?: ($bill->budgetHead?->description ?? '')));
        $pol = strtolower(trim((string) ($bill->pol_table_type ?? '')));

        if ($headOfAcc !== '') {
            $label = $headOfAcc;
        } elseif ($code !== '' && $desc !== '') {
            $label = "{$code} - {$desc}";
        } elseif ($desc !== '') {
            $label = $desc;
        } elseif ($code !== '') {
            $label = $code;
        } elseif ($pol !== '') {
            $label = match ($pol) {
                'pol_charges' => 'POL Charges',
                'cng' => 'CNG',
                'generator' => 'Generator',
                default => strtoupper(str_replace('_', ' ', $pol)),
            };
        } else {
            $label = 'Standard / General';
        }

        $rawDesc = $desc !== '' ? $desc : $headOfAcc;
        if ($rawDesc !== '') {
            if ($code !== '') {
                $rawDesc = trim((string) preg_replace('/^' . preg_quote($code, '/') . '\s*[-:]\s*/i', '', $rawDesc));
            }
            $rawDesc = trim((string) preg_replace('/^[a-z0-9]+(?:-[a-z0-9]+)*\s*[-:]\s+/i', '', $rawDesc));
        }
        $normDesc = trim((string) preg_replace('/\s+/', ' ', preg_replace('/[^a-z0-9\s]/', ' ', mb_strtolower($rawDesc)) ?? ''));
        $normCode = trim((string) preg_replace('/[^a-z0-9]/', '', mb_strtolower($code)));

        if ($normDesc !== '') {
            $key = $normDesc;
        } elseif ($normCode !== '') {
            $key = $normCode;
        } elseif ($pol !== '') {
            $key = 'pol:' . $pol;
        } else {
            $key = '';
        }

        return [
            'key' => $key,
            'label' => $label,
        ];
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
     * Resolve Department from Cost Center string, Bill history, or normalized Department Name.
     */
    public static function resolveDepartment(?string $costCenter, ?string $deptName, ?Collection $departments = null): ?Department
    {
        $depts = $departments ?? Department::all();
        $normCc = self::normalizeCostCenter($costCenter);
        $rawCc = mb_strtolower(trim((string) $costCenter));
        $normName = self::normalizeDepartmentKey($deptName);

        // 1. Exact normalized Cost Center match against Department master code/description
        if ($normCc !== '') {
            foreach ($depts as $d) {
                if (self::normalizeCostCenter($d->code) === $normCc) {
                    return $d;
                }
                if (self::normalizeCostCenter($d->cost_center_description) === $normCc) {
                    return $d;
                }
            }
        }

        // 2. Check existing non-cancelled Bills using that Cost Center (handles Secondary/Department sub-cost-centers like KA-7998 on KA-8914 dept)
        if ($normCc !== '') {
            $billDeptId = Bill::whereNotIn('status', ['cancelled', 'rejected'])
                ->whereNotNull('department_id')
                ->whereRaw("REPLACE(REPLACE(REPLACE(UPPER(COALESCE(cost_center, '')), '-', ''), ' ', ''), '.', '') = ?", [$normCc])
                ->orderByDesc('id')
                ->value('department_id');
            if ($billDeptId && ($found = $depts->firstWhere('id', (int) $billDeptId))) {
                return $found;
            }
        }

        // 3. Normalized Department Name exact or containment match (ignores commas, punctuation, "PMG" shorthand)
        if ($normName !== '') {
            foreach ($depts as $d) {
                $dn = self::normalizeDepartmentKey($d->name);
                if ($dn !== '' && ($dn === $normName || str_contains($dn, $normName) || str_contains($normName, $dn))) {
                    return $d;
                }
                $descNorm = self::normalizeDepartmentKey($d->cost_center_description);
                if ($descNorm !== '' && ($descNorm === $normName || str_contains($descNorm, $normName) || str_contains($normName, $descNorm))) {
                    return $d;
                }
            }
        }

        // 4. Core token overlap match (e.g., "CHIEF CONTROLLER OF STAMPS KARACHI" <-> "Chief Controller of Stamps, Sindh")
        if ($deptName !== null && trim($deptName) !== '') {
            foreach ($depts as $d) {
                if (self::departmentsLikelyMatch($d->name, $deptName)
                    || self::departmentsLikelyMatch($d->cost_center_description, $deptName)) {
                    return $d;
                }
            }
        }

        // 5. Partial substring cost center fallback
        if ($rawCc !== '') {
            foreach ($depts as $d) {
                if (str_contains(mb_strtolower((string) $d->code), $rawCc)
                    || str_contains(mb_strtolower((string) $d->cost_center_description), $rawCc)) {
                    return $d;
                }
            }
        }

        return null;
    }

    /**
     * Load all non-cancelled Bills belonging to a Department and/or Cost Center (hyphen- & punctuation-insensitive).
     */
    public static function fetchDepartmentBills(?int $departmentId, ?string $costCenter = null, ?string $departmentName = null): Collection
    {
        $normCc = self::normalizeCostCenter($costCenter);
        $resolvedName = $departmentName;
        if (!$resolvedName && $departmentId) {
            $resolvedName = Department::find($departmentId)?->name;
        }

        $billsQuery = Bill::with(['company', 'department', 'budgetHead'])
            ->whereNotIn('status', ['cancelled', 'rejected']);

        if ($departmentId || $normCc !== '') {
            $billsQuery->where(function ($q) use ($departmentId, $costCenter, $normCc) {
                $has = false;
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                    $has = true;
                }
                if ($costCenter !== null && trim($costCenter) !== '') {
                    $method = $has ? 'orWhere' : 'where';
                    $q->{$method}('cost_center', trim($costCenter));
                    $has = true;
                }
                if ($normCc !== '') {
                    $q->orWhereRaw("REPLACE(REPLACE(REPLACE(UPPER(COALESCE(cost_center, '')), '-', ''), ' ', ''), '.', '') = ?", [$normCc]);
                }
            });
            $bills = $billsQuery->orderByDesc('invoice_date')->orderByDesc('id')->get();
        } else {
            $bills = collect();
        }

        if ($bills->isEmpty() && $resolvedName !== null && trim($resolvedName) !== '') {
            $bills = Bill::with(['company', 'department'])
                ->whereNotIn('status', ['cancelled', 'rejected'])
                ->orderByDesc('invoice_date')
                ->orderByDesc('id')
                ->get()
                ->filter(fn (Bill $b) => self::departmentsLikelyMatch($b->department?->name ?? $b->department_name, $resolvedName))
                ->values();
        }

        return $bills;
    }

    /**
     * Reconcile a Department's AGPR Cheques against the Department's Bills using exact Excel reverse-tax formulas,
     * keeping variance-mismatched Pending Bills un-selected & pairing them with closest AGPR cheques for confirmation.
     */
    public static function reconcileDepartment(?int $departmentId, ?string $costCenter = null, ?string $departmentName = null): array
    {
        $normCc = self::normalizeCostCenter($costCenter);

        if (!$departmentId && ($normCc !== '' || trim((string) $departmentName) !== '')) {
            $resolvedDept = self::resolveDepartment($costCenter, $departmentName);
            $departmentId = $resolvedDept?->id;
            if (!$departmentName && $resolvedDept) {
                $departmentName = $resolvedDept->name;
            }
        }
        $deptObj = $departmentId ? Department::find($departmentId) : null;
        $effectiveDeptName = $departmentName ?: $deptObj?->name;

        if (!$departmentId && $normCc === '' && trim((string) $effectiveDeptName) === '') {
            return [
                'cheque_rows' => [],
                'bills_status' => [],
                'pending_bills' => [],
                'cleared_bills' => [],
            ];
        }

        // 1. Fetch AGPR pending/matched entries for this Department / Cost Centre
        $allPendingAgpr = ChequeAgprEntry::with('matchedBill')
            ->where('reconciliation_status', '!=', 'reconciled')
            ->orderBy('cheque_date')
            ->orderBy('id')
            ->get();

        if ($normCc !== '') {
            $agprEntries = $allPendingAgpr->filter(fn ($e) => self::normalizeCostCenter($e->cost_center) === $normCc)->values();
            // Fallback: if user switched Cost Center cleanly to department's master code (e.g. KA-8914) while AGPR has KA7998 for the same department
            if ($agprEntries->isEmpty() && ($departmentId || $effectiveDeptName)) {
                $agprEntries = $allPendingAgpr->filter(function ($e) use ($departmentId, $effectiveDeptName) {
                    if ($departmentId && (int) $e->department_id === (int) $departmentId) {
                        return true;
                    }
                    return $effectiveDeptName && self::departmentsLikelyMatch($e->department_name, $effectiveDeptName);
                })->values();
            }
        } else {
            $agprEntries = $allPendingAgpr->filter(function ($e) use ($departmentId, $effectiveDeptName) {
                if ($departmentId && (int) $e->department_id === (int) $departmentId) {
                    return true;
                }
                return $effectiveDeptName && self::departmentsLikelyMatch($e->department_name, $effectiveDeptName);
            })->values();
        }

        // 2. Fetch Department Bills
        $allDeptBills = self::fetchDepartmentBills($departmentId, $costCenter, $effectiveDeptName);

        // Check bills already cleared in existing Cheque records (including combined multi-bill links)
        $settledChequeMap = self::buildSettledBillChequeMap($allDeptBills->pluck('id')->all());
        $alreadySettledBillIds = array_fill_keys(array_keys($settledChequeMap), true);

        // Only bills backed by an actual saved Cheque record are considered cleared in Cheque Reconciliation.
        // Bills without a saved Cheque remain open so single or combined multi-bill matching can reconcile them.
        $openBills = $allDeptBills->filter(function ($b) use ($alreadySettledBillIds) {
            return !isset($alreadySettledBillIds[$b->id]);
        })->values();

        // 3. Score candidate exact/near-exact auto-matches (AGPR entry <-> Open Bill)
        $candidates = [];
        $usedEntryIds = [];
        $usedBillIds = [];
        $entryMatchMap = [];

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

                $hasExplicitBill = $entry->bill_amount !== null && (float) $entry->bill_amount > 0;
                $best = self::pickBestModeForBillAndCheque($bill, $chqAmt, $entry->agpr_status);
                $diff = $best['diff'];

                // Auto-match ONLY close formula hits (~1% clamped Rs 20..100; <= Rs 15 if unaligned).
                // Bills with larger tax differences stay Pending & Highlighted for user confirmation!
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

        // 3b. Auto-detect Multi-Bill Combined matches (2..5 open bills of same Vendor summing cleanly to 1 unmatched Cheque, e.g. POL 4,000 + 6,000 = 10,000)
        foreach ($agprEntries as $entry) {
            if (isset($usedEntryIds[$entry->id])) {
                continue;
            }
            $remainingSameCoBills = $openBills->filter(function ($b) use ($usedBillIds, $entry) {
                if (isset($usedBillIds[$b->id])) {
                    return false;
                }
                if (self::effectiveBillAmount($b) <= 0) {
                    return false;
                }
                return self::companiesLikelyMatch($entry->company_name, $b->company?->company_name);
            })->values()->all();

            if (count($remainingSameCoBills) < 2) {
                continue;
            }

            $comboHit = self::findBestCombinedSubsetForCheque($entry, $remainingSameCoBills);
            if ($comboHit !== null) {
                $comboBills = $comboHit['bills'];
                $entryMatchMap[$entry->id] = [
                    'bill' => $comboBills[0],
                    'combined_bills' => $comboBills,
                    'combined_bill_amount' => $comboHit['bill_amount'],
                    'tax_mode' => $comboHit['tax_mode'],
                    'expected_cheque' => $comboHit['expected_cheque'],
                    'diff' => $comboHit['diff'],
                    'match_source' => 'auto_combined',
                ];
                $usedEntryIds[$entry->id] = true;
                foreach ($comboBills as $cb) {
                    $usedBillIds[$cb->id] = true;
                }
            }
        }

        // 4. Build enriched Sheet-1 & Sheet-2 rows for each AGPR entry
        $chequeRows = [];
        foreach ($agprEntries as $entry) {
            $match = $entryMatchMap[$entry->id] ?? null;
            $chqAmt = self::roundRupee((float) $entry->cheque_amount);

            if ($match) {
                $bill = $match['bill'];
                $combinedBills = $match['combined_bills'] ?? [$bill];
                $isCombinedAuto = count($combinedBills) > 1;
                $combinedIds = $isCombinedAuto ? array_values(array_map(fn ($b) => (int) $b->id, $combinedBills)) : [];
                $matchedBillNumStr = $isCombinedAuto
                    ? implode(', ', array_map(fn ($b) => (string) $b->bill_number, $combinedBills))
                    : (string) $bill->bill_number;
                $billAmt = $isCombinedAuto
                    ? (float) ($match['combined_bill_amount'] ?? array_sum(array_map(fn ($b) => self::effectiveBillAmount($b), $combinedBills)))
                    : self::effectiveBillAmount($bill);
                $taxMode = self::normalizeTaxMode($match['tax_mode']);
                $calc = self::calculateRowFormulas($chqAmt, $billAmt, $taxMode);
                $chequeRows[] = array_merge($calc, [
                    'agpr_entry_id' => $entry->id,
                    'bill_id' => $bill->id,
                    'combined_bill_ids' => $combinedIds,
                    'is_combined_match' => $isCombinedAuto,
                    'matched_bill_number' => $matchedBillNumStr,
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
                    'suggested_bill' => null,
                ]);
            } else {
                $explicitBill = $entry->bill_amount !== null ? self::roundRupee((float) $entry->bill_amount) : 0.0;
                if ($explicitBill > 0) {
                    $taxMode = self::inferModeFromKnownPair($explicitBill, $chqAmt, $entry->agpr_status);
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
                    'suggested_bill' => null,
                ]);
            }
        }

        // 5. Partition Bills into Pending (listed first!) vs Matched/Cleared
        $billsStatus = [];
        $pendingBillModels = [];

        foreach ($allDeptBills as $bill) {
            $billAmt = self::effectiveBillAmount($bill);
            $settledInfo = $settledChequeMap[$bill->id] ?? null;
            $isSettledInBatch = ($settledInfo !== null);
            $isMatchedNow = isset($usedBillIds[$bill->id]);

            $matchedEntry = null;
            $matchedEntryIsCombined = false;
            if ($isMatchedNow) {
                foreach ($entryMatchMap as $eid => $m) {
                    $mBills = $m['combined_bills'] ?? [$m['bill']];
                    foreach ($mBills as $mb) {
                        if ((int) $mb->id === (int) $bill->id) {
                            $matchedEntry = $agprEntries->firstWhere('id', $eid);
                            $matchedEntryIsCombined = count($mBills) > 1;
                            break 2;
                        }
                    }
                }
            }

            $headInfo = self::billAccountHeadInfo($bill);
            $item = [
                'id' => $bill->id,
                'bill_number' => $bill->bill_number,
                'company_name' => $bill->company?->company_name ?? '-',
                'department_id' => $bill->department_id,
                'department_name' => $bill->department?->name ?? ($bill->department_name ?: ($effectiveDeptName ?? '-')),
                'cost_center' => $bill->cost_center ?: ($bill->department?->code ?? '-'),
                'account_head_key' => $headInfo['key'],
                'account_head_label' => $headInfo['label'],
                'tax_type' => $bill->tax_type ?? 'without_tax',
                'pol_table_type' => $bill->pol_table_type,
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
                'cleared_by_cheque' => $isSettledInBatch,
                'reconcile_status' => $isSettledInBatch ? 'cleared' : ($isMatchedNow ? 'matched' : 'pending'),
                'is_combined_match' => (bool) ($settledInfo['is_combined'] ?? $matchedEntryIsCombined),
                'matched_document_number' => $matchedEntry?->document_number ?? ($settledInfo['document_number'] ?? null),
                'matched_token_number' => $matchedEntry?->token_number ?? ($settledInfo['token_number'] ?? null),
                'matched_cheque_amount' => $matchedEntry
                    ? self::roundRupee((float) $matchedEntry->cheque_amount)
                    : ($settledInfo['cheque_amount'] ?? null),
                'suggested_cheque' => null,
            ];

            $billsStatus[] = $item;
            if (!$isSettledInBatch && !$isMatchedNow) {
                $pendingBillModels[$bill->id] = $bill;
            }
        }

        // 6. Compute closest 1-to-1 suggestions between Remaining Pending Bills and Remaining Unmatched Cheques
        if (!empty($pendingBillModels) && !empty($chequeRows)) {
            $unmatchedRows = [];
            foreach ($chequeRows as $rIdx => $r) {
                if (empty($r['bill_id'])) {
                    $unmatchedRows[$rIdx] = $r;
                }
            }
            $pairings = self::pairClosestPendingBills($unmatchedRows, array_values($pendingBillModels));
            foreach ($pairings as $pair) {
                $rIdx = $pair['row_index'];
                $bId = $pair['bill_id'];
                if (isset($chequeRows[$rIdx])) {
                    $chequeRows[$rIdx]['suggested_bill'] = [
                        'bill_id' => $bId,
                        'bill_number' => $pair['bill_number'],
                        'company_name' => $pair['company_name'],
                        'bill_amount' => $pair['bill_amount'],
                        'tax_type' => $pair['tax_type'],
                        'gst_rate' => $pair['gst_rate'],
                        'tax_mode' => $pair['tax_mode'],
                        'tax_mode_label' => $pair['tax_mode_label'],
                        'expected_cheque' => $pair['expected_cheque'],
                        'variance' => $pair['variance'],
                        'same_company' => $pair['same_company'],
                    ];
                }
                foreach ($billsStatus as &$bs) {
                    if ((int) $bs['id'] === (int) $bId) {
                        $bs['suggested_cheque'] = [
                            'row_index' => $rIdx,
                            'agpr_entry_id' => $pair['agpr_entry_id'],
                            'token_number' => $pair['token_number'],
                            'document_number' => $pair['document_number'],
                            'cheque_amount' => $pair['cheque_amount'],
                            'company_name' => $chequeRows[$rIdx]['company_name'] ?? $pair['company_name'],
                            'tax_mode' => $pair['tax_mode'],
                            'tax_mode_label' => $pair['tax_mode_label'],
                            'expected_cheque' => $pair['expected_cheque'],
                            'variance' => $pair['variance'],
                            'same_company' => $pair['same_company'],
                        ];
                        break;
                    }
                }
                unset($bs);
            }
        }

        // Put highlighted Pending Bills FIRST at the top of bills_status, then Matched, then Cleared
        usort($billsStatus, function ($a, $b) {
            $order = ['pending' => 0, 'matched' => 1, 'cleared' => 2];
            $oa = $order[$a['reconcile_status']] ?? 9;
            $ob = $order[$b['reconcile_status']] ?? 9;
            if ($oa !== $ob) {
                return $oa <=> $ob;
            }
            return (int) $b['id'] <=> (int) $a['id'];
        });

        $pendingBills = array_values(array_filter($billsStatus, fn ($b) => $b['reconcile_status'] === 'pending'));
        $clearedBills = array_values(array_filter($billsStatus, fn ($b) => $b['reconcile_status'] !== 'pending'));

        return [
            'cheque_rows' => $chequeRows,
            'bills_status' => $billsStatus,
            'pending_bills' => $pendingBills,
            'cleared_bills' => $clearedBills,
        ];
    }

    /**
     * Find closest 1-to-1 Pending Bill <-> Unmatched Sheet-1 Row pairings with full tax formula breakdown.
     */
    public static function pairClosestPendingBills(array $unmatchedRowsByIndex, array $pendingBills, bool $requireClose = false): array
    {
        $candidates = [];
        foreach ($unmatchedRowsByIndex as $rIdx => $row) {
            $chqAmt = self::roundRupee((float) ($row['cheque_amount'] ?? 0));
            if ($chqAmt <= 0) {
                continue;
            }
            $rowCompany = (string) ($row['company_name'] ?? '');
            $agprStatus = $row['agpr_status'] ?? null;

            foreach ($pendingBills as $bill) {
                if (!$bill instanceof Bill) {
                    continue;
                }
                $billAmt = self::effectiveBillAmount($bill);
                if ($billAmt <= 0) {
                    continue;
                }
                $sameCo = self::companiesLikelyMatch($rowCompany, $bill->company?->company_name);
                $best = self::pickBestModeForBillAndCheque($bill, $chqAmt, $agprStatus);
                $ratio = $best['diff'] / max(1.0, (float) $best['expected']);
                if ($requireClose && !$sameCo && $ratio > 0.35) {
                    continue;
                }
                $calc = self::calculateRowFormulas($chqAmt, $billAmt, $best['mode']);
                $candidates[] = [
                    'row_index' => (int) $rIdx,
                    'agpr_entry_id' => $row['agpr_entry_id'] ?? null,
                    'token_number' => (string) ($row['token_number'] ?? ''),
                    'document_number' => (string) ($row['document_number'] ?? ''),
                    'cheque_company_name' => $rowCompany,
                    'bill_id' => (int) $bill->id,
                    'bill_number' => (string) $bill->bill_number,
                    'company_name' => (string) ($bill->company?->company_name ?? $rowCompany),
                    'bill_amount' => $billAmt,
                    'cheque_amount' => $chqAmt,
                    'tax_type' => $bill->tax_type ?? 'without_tax',
                    'gst_rate' => (float) ($bill->gst_rate ?? 0),
                    'tax_mode' => $best['mode'],
                    'tax_mode_label' => self::taxModeLabel($best['mode']),
                    'expected_cheque' => $best['expected'],
                    'variance' => $best['diff'],
                    'variance_ratio' => $ratio,
                    'same_company' => $sameCo ? 1 : 0,
                    'exact_company' => (self::normalizeCompanyKey($rowCompany) === self::normalizeCompanyKey($bill->company?->company_name)) ? 1 : 0,
                    'aligned' => $best['aligned'] ? 1 : 0,
                    'calc' => $calc,
                ];
            }
        }

        usort($candidates, function ($a, $b) {
            if ($a['exact_company'] !== $b['exact_company']) {
                return $b['exact_company'] <=> $a['exact_company'];
            }
            if ($a['same_company'] !== $b['same_company']) {
                return $b['same_company'] <=> $a['same_company'];
            }
            if ($a['aligned'] !== $b['aligned']) {
                return $b['aligned'] <=> $a['aligned'];
            }
            $rCmp = $a['variance_ratio'] <=> $b['variance_ratio'];
            return $rCmp !== 0 ? $rCmp : ($a['variance'] <=> $b['variance']);
        });

        $usedRows = [];
        $usedBills = [];
        $pairs = [];
        foreach ($candidates as $c) {
            if (isset($usedRows[$c['row_index']]) || isset($usedBills[$c['bill_id']])) {
                continue;
            }
            $usedRows[$c['row_index']] = true;
            $usedBills[$c['bill_id']] = true;
            $pairs[] = $c;
        }

        return $pairs;
    }

    /**
     * Backend closest-match search invoked from UI before showing confirmation popup.
     */
    public static function findClosestMatchesForRows(
        array $sheet1Rows,
        ?int $departmentId,
        ?string $costCenter = null,
        ?string $departmentName = null,
        ?int $targetRowIdx = null,
        ?int $targetBillId = null
    ): array {
        $normCc = self::normalizeCostCenter($costCenter);
        if (!$departmentId && ($normCc !== '' || trim((string) $departmentName) !== '')) {
            $departmentId = self::resolveDepartment($costCenter, $departmentName)?->id;
        }
        $deptObj = $departmentId ? Department::find($departmentId) : null;
        $effectiveDeptName = $departmentName ?: $deptObj?->name;

        $allDeptBills = self::fetchDepartmentBills($departmentId, $costCenter, $effectiveDeptName);
        $alreadySettled = array_fill_keys(array_keys(self::buildSettledBillChequeMap($allDeptBills->pluck('id')->all())), true);

        $linkedInUi = [];
        $unmatchedRows = [];
        foreach ($sheet1Rows as $idx => $r) {
            $hasAnyBill = false;
            if (!empty($r['bill_id'])) {
                $linkedInUi[(int) $r['bill_id']] = true;
                $hasAnyBill = true;
            }
            if (is_array($r['combined_bill_ids'] ?? null)) {
                foreach ($r['combined_bill_ids'] as $cbId) {
                    if ((int) $cbId > 0) {
                        $linkedInUi[(int) $cbId] = true;
                        $hasAnyBill = true;
                    }
                }
            }
            if (!$hasAnyBill) {
                $unmatchedRows[(int) $idx] = $r;
            }
        }

        $pendingBills = $allDeptBills->filter(function (Bill $b) use ($alreadySettled, $linkedInUi) {
            return !isset($alreadySettled[$b->id]) && !isset($linkedInUi[$b->id]);
        })->values()->all();

        if ($targetBillId !== null) {
            $targetBill = collect($pendingBills)->firstWhere('id', $targetBillId);
            if (!$targetBill) {
                return [];
            }
            $allPairs = self::pairClosestPendingBills($unmatchedRows, $pendingBills);
            $matched = collect($allPairs)->firstWhere('bill_id', $targetBillId);
            if (!$matched) {
                $fallbackPairs = self::pairClosestPendingBills($unmatchedRows, [$targetBill]);
                $matched = $fallbackPairs[0] ?? null;
            }
            return $matched ? [$matched] : [];
        }

        if ($targetRowIdx !== null) {
            if (!isset($unmatchedRows[$targetRowIdx])) {
                return [];
            }
            $allPairs = self::pairClosestPendingBills($unmatchedRows, $pendingBills);
            $matched = collect($allPairs)->firstWhere('row_index', $targetRowIdx);
            if (!$matched) {
                $fallbackPairs = self::pairClosestPendingBills([$targetRowIdx => $unmatchedRows[$targetRowIdx]], $pendingBills);
                $matched = $fallbackPairs[0] ?? null;
            }
            return $matched ? [$matched] : [];
        }

        return self::pairClosestPendingBills($unmatchedRows, $pendingBills);
    }

    /**
     * Test Excel formulas against a (Bill, Cheque Amount) pair, strictly respecting declared GST/SST/POL tax family.
     */
    public static function pickBestModeForBillAndCheque(Bill $bill, float $chequeAmount, ?string $agprStatus = null): array
    {
        return self::pickBestModeForAmountAndFamily(
            self::effectiveBillAmount($bill),
            self::billTaxFamily($bill),
            $chequeAmount,
            $agprStatus
        );
    }

    /**
     * Shared formula scorer for both single bills and combined multi-bill sums.
     */
    protected static function pickBestModeForAmountAndFamily(float $billAmt, string $family, float $chequeAmount, ?string $agprStatus = null): array
    {
        $billAmt = self::roundRupee($billAmt);
        $chequeAmt = self::roundRupee($chequeAmount);

        $declaredModes = match ($family) {
            'gst' => [self::TAX_MODE_GST_18_20, self::TAX_MODE_GST_18_80, self::TAX_MODE_GST_18_100],
            'sst' => [self::TAX_MODE_SST_15_20, self::TAX_MODE_SST_15_80, self::TAX_MODE_SST_15_100],
            'without_tax' => [self::TAX_MODE_WITHOUT_TAX],
            default => [],
        };

        if (!empty($declaredModes)) {
            $candidateModes = $declaredModes;
        } else {
            $st = mb_strtolower(trim((string) $agprStatus));
            if (str_contains($st, 'purchas') || str_contains($st, 'gst')) {
                $declaredModes = [self::TAX_MODE_GST_18_20, self::TAX_MODE_GST_18_80, self::TAX_MODE_GST_18_100];
            } elseif (str_contains($st, 'repair') || str_contains($st, 'sst')) {
                $declaredModes = [self::TAX_MODE_SST_15_20, self::TAX_MODE_SST_15_80, self::TAX_MODE_SST_15_100];
            }
            $candidateModes = self::allFormulaModes();
        }

        $best = null;
        foreach ($candidateModes as $m) {
            $expected = self::expectedChequeForMode($billAmt, $m);
            $diff = self::roundRupee(abs($expected - $chequeAmt));
            $aligned = in_array($m, $declaredModes, true) || empty($declaredModes);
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

    /**
     * Find a 2..5 bill subset from the same vendor & same Head of Account whose summed net/formula total matches an unmatched Cheque.
     *
     * @param  array<int, Bill>  $companyBills
     * @return array<string, mixed>|null
     */
    protected static function findBestCombinedSubsetForCheque(ChequeAgprEntry $entry, array $companyBills): ?array
    {
        $chqAmt = self::roundRupee((float) $entry->cheque_amount);
        if ($chqAmt <= 0 || count($companyBills) < 2) {
            return null;
        }

        // Only allow auto-combining bills that belong to the SAME Head of Account (e.g. Water + Water)
        $byHead = [];
        foreach ($companyBills as $bill) {
            $hKey = self::billAccountHeadInfo($bill)['key'];
            $byHead[$hKey][] = $bill;
        }

        $hasExplicitBill = $entry->bill_amount !== null && (float) $entry->bill_amount > 0;
        $explicitBill = $hasExplicitBill ? self::roundRupee((float) $entry->bill_amount) : 0.0;
        $bestCombo = null;

        foreach ($byHead as $headGroup) {
            if (count($headGroup) < 2) {
                continue;
            }
            $pool = array_slice(array_values($headGroup), 0, 12);
            $n = count($pool);
            $maxMask = 1 << $n;

            for ($mask = 3; $mask < $maxMask; $mask++) {
                $subset = [];
                for ($i = 0; $i < $n; $i++) {
                    if (($mask & (1 << $i)) !== 0) {
                        $subset[] = $pool[$i];
                    }
                }
                $cnt = count($subset);
                if ($cnt < 2 || $cnt > 5) {
                    continue;
                }

                $totalBill = 0.0;
                $families = [];
                foreach ($subset as $b) {
                    $totalBill += self::effectiveBillAmount($b);
                    $families[self::billTaxFamily($b)] = true;
                }
                $totalBill = self::roundRupee($totalBill);
                $sharedFamily = count($families) === 1 ? (string) array_key_first($families) : 'mixed';

                $bestMode = self::pickBestModeForAmountAndFamily($totalBill, $sharedFamily, $chqAmt, $entry->agpr_status);
                $alignedTol = ($sharedFamily === 'without_tax')
                    ? 5.0
                    : max(20.0, min(100.0, self::roundRupee($totalBill * 0.01)));
                $tol = $bestMode['aligned'] ? $alignedTol : 10.0;
                $explicitMatch = $hasExplicitBill && abs($explicitBill - $totalBill) <= $alignedTol;

                if ($bestMode['diff'] > $tol && !$explicitMatch) {
                    continue;
                }

                $effectiveDiff = $explicitMatch ? min($bestMode['diff'], 0.0) : $bestMode['diff'];
                // Lower diff wins; tie-breaker favors aligned tax family and smaller subset count
                $rankScore = ($effectiveDiff * 10.0) + ($bestMode['aligned'] ? 0.0 : 5.0) + ($cnt * 0.1);
                if ($bestCombo === null || $rankScore < $bestCombo['rank_score']) {
                    $bestCombo = [
                        'bills' => $subset,
                        'bill_amount' => $totalBill,
                        'tax_mode' => $bestMode['mode'],
                        'expected_cheque' => $bestMode['expected'],
                        'diff' => $effectiveDiff,
                        'rank_score' => $rankScore,
                    ];
                }
            }
        }

        return $bestCombo;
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
     * Build lookup map [bill_id => cheque settlement metadata] supporting single & combined multi-bill cheques.
     *
     * @param  array<int, int>|null  $filterBillIds
     * @return array<int, array<string, mixed>>
     */
    public static function buildSettledBillChequeMap(?array $filterBillIds = null): array
    {
        $filterLookup = $filterBillIds !== null ? array_flip(array_map('intval', $filterBillIds)) : null;
        $cheques = Cheque::query()
            ->where(function ($q) {
                $q->whereNotNull('bill_id')->orWhereNotNull('combined_bill_ids');
            })
            ->get(['id', 'bill_id', 'combined_bill_ids', 'token_number', 'document_number', 'cheque_amount']);

        $map = [];
        foreach ($cheques as $chq) {
            $ids = $chq->linkedBillIds();
            $isCombined = count($ids) > 1;
            foreach ($ids as $bid) {
                if ($filterLookup !== null && !isset($filterLookup[$bid])) {
                    continue;
                }
                $map[$bid] = [
                    'cheque_id' => $chq->id,
                    'token_number' => $chq->token_number,
                    'document_number' => $chq->document_number,
                    'cheque_amount' => self::roundRupee((float) $chq->cheque_amount),
                    'is_combined' => $isCombined,
                ];
            }
        }

        return $map;
    }

    /**
     * Collect all Pending Bills (Bills not cleared by any saved ChequeBatch/Cheque and not marked paid).
     */
    public static function getPendingBills(?int $departmentId = null, ?string $costCenter = null, ?string $companyName = null): Collection
    {
        $settledBillIds = array_keys(self::buildSettledBillChequeMap());

        $query = Bill::with(['department', 'company', 'budgetHead'])
            ->whereNotIn('status', ['paid', 'cancelled', 'rejected'])
            ->when(!empty($settledBillIds), fn ($q) => $q->whereNotIn('id', $settledBillIds));

        $normCc = self::normalizeCostCenter($costCenter);
        if (!$departmentId && $normCc !== '') {
            $departmentId = self::resolveDepartment($costCenter, null)?->id;
        }

        if ($departmentId || $normCc !== '') {
            $query->where(function ($q) use ($departmentId, $costCenter, $normCc) {
                $has = false;
                if ($departmentId) {
                    $q->where('department_id', $departmentId);
                    $has = true;
                }
                if ($normCc !== '') {
                    $method = $has ? 'orWhereRaw' : 'whereRaw';
                    $q->{$method}("REPLACE(REPLACE(REPLACE(UPPER(COALESCE(cost_center, '')), '-', ''), ' ', ''), '.', '') = ?", [$normCc]);
                    if ($costCenter !== null && trim($costCenter) !== '') {
                        $q->orWhereHas('department', fn ($dq) => $dq->where('code', trim($costCenter))->orWhere('cost_center_description', trim($costCenter)));
                    }
                }
            });
        }

        $bills = $query->orderByDesc('invoice_date')->orderByDesc('id')->get();
        if ($companyName !== null && trim($companyName) !== '') {
            $bills = $bills->filter(fn ($b) => self::companiesLikelyMatch($b->company?->company_name, $companyName))->values();
        }

        return $bills->map(function (Bill $b) {
            $amt = self::effectiveBillAmount($b);
            $headInfo = self::billAccountHeadInfo($b);
            return [
                'id' => $b->id,
                'bill_number' => $b->bill_number,
                'department_id' => $b->department_id,
                'department_name' => $b->department?->name ?? ($b->department_name ?: '-'),
                'cost_center' => $b->cost_center ?: ($b->department?->code ?? '-'),
                'company_name' => $b->company?->company_name ?? '-',
                'account_head_key' => $headInfo['key'],
                'account_head_label' => $headInfo['label'],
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
