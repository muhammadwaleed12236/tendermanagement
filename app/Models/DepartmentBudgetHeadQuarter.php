<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentBudgetHeadQuarter extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_budget_head_id',
        'department_id',
        'financial_year',
        'quarter_number',
        'quarter_label',
        'released_budget',
        'ytd_released_budget',
        'expenditure',
        'ytd_expenditure',
        'released_budget_balance',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'quarter_number' => 'integer',
            'released_budget' => 'decimal:2',
            'ytd_released_budget' => 'decimal:2',
            'expenditure' => 'decimal:2',
            'ytd_expenditure' => 'decimal:2',
            'released_budget_balance' => 'decimal:2',
        ];
    }

    public function budgetHead(): BelongsTo
    {
        return $this->belongsTo(DepartmentBudgetHead::class, 'department_budget_head_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public static function normalizeQuarterNumber(?string $quarter): ?int
    {
        $raw = strtolower(trim((string) $quarter));
        if ($raw === '') {
            return null;
        }
        return match (true) {
            preg_match('/^(q?1|1st|first)$/i', $raw) === 1 || preg_match('/^(q?1|1st|first)\b/i', $raw) === 1 || str_contains($raw, '1st') || str_contains($raw, 'first') || str_contains($raw, 'q1') => 1,
            preg_match('/^(q?2|2nd|second)$/i', $raw) === 1 || preg_match('/^(q?2|2nd|second)\b/i', $raw) === 1 || str_contains($raw, '2nd') || str_contains($raw, 'second') || str_contains($raw, 'q2') => 2,
            preg_match('/^(q?3|3rd|third)$/i', $raw) === 1 || preg_match('/^(q?3|3rd|third)\b/i', $raw) === 1 || str_contains($raw, '3rd') || str_contains($raw, 'third') || str_contains($raw, 'q3') => 3,
            preg_match('/^(q?4|4th|fourth)$/i', $raw) === 1 || preg_match('/^(q?4|4th|fourth)\b/i', $raw) === 1 || str_contains($raw, '4th') || str_contains($raw, 'fourth') || str_contains($raw, 'q4') => 4,
            default => null,
        };
    }

    public static function normalizeHeadCode(?string $code): string
    {
        return strtoupper((string) preg_replace('/[\s\-_]+/', '', trim((string) $code)));
    }

    public static function canonicalQuarterLabel(int $quarterNumber): string
    {
        return match ($quarterNumber) {
            1 => '1st Qtr',
            2 => '2nd Qtr',
            3 => '3rd Qtr',
            4 => '4th Qtr',
            default => '1st Qtr',
        };
    }

    public static function fullQuarterName(int $quarterNumber): string
    {
        return match ($quarterNumber) {
            1 => 'First Quarter',
            2 => 'Second Quarter',
            3 => 'Third Quarter',
            4 => 'Fourth Quarter',
            default => 'First Quarter',
        };
    }

    public static function stripFyPrefix(?string $year): string
    {
        return trim((string) preg_replace('/^\s*FY\s+/i', '', trim((string) $year)));
    }

    public static function normalizeYearKey(?string $year): string
    {
        $clean = self::stripFyPrefix($year);
        if (preg_match('/^(\d{4})\s*-\s*(\d{2})$/', $clean, $m)) {
            return $m[1] . '-' . substr($m[1], 0, 2) . $m[2];
        }
        return strtoupper($clean);
    }
}
