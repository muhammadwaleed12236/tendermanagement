<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DepartmentBudgetHead extends Model
{
    use HasFactory;

    protected $fillable = [
        'department_id',
        'year',
        'quarter',
        'import_mode',
        'head_code',
        'head_name',
        'bill_to_name',
        'original_budget',
        'expenditure',
        'released_budget',
        'client_released_balance',
        'max_one_bill_limit',
        'legacy_released_offset',
        'notes',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'original_budget' => 'decimal:2',
            'expenditure' => 'decimal:2',
            'released_budget' => 'decimal:2',
            'client_released_balance' => 'decimal:2',
            'max_one_bill_limit' => 'decimal:2',
            'legacy_released_offset' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function quarters(): HasMany
    {
        return $this->hasMany(DepartmentBudgetHeadQuarter::class, 'department_budget_head_id')
            ->orderBy('quarter_number');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class, 'budget_head_id');
    }

    /**
     * Financial year string with any visible FY prefix stripped for UI display.
     */
    public function getDisplayYearAttribute(): string
    {
        return DepartmentBudgetHeadQuarter::stripFyPrefix($this->year);
    }

    /**
     * Client-provided released budget balance (if explicitly stored) or calculated released - expenditure.
     */
    public function getReleasedBalanceAttribute(): float
    {
        if ($this->client_released_balance !== null) {
            return max(0, (float) $this->client_released_balance);
        }
        return max(0, (float) $this->released_budget - (float) $this->expenditure);
    }

    public function isPolHead(): bool
    {
        return self::isPolHeadCodeOrName($this->head_code, $this->head_name);
    }

    /**
     * Identify official POL (Petroleum, Oil, Lubricants / CNG / Generator POL) account heads.
     */
    public static function isPolHeadCodeOrName(?string $code, ?string $name = null): bool
    {
        $normCode = DepartmentBudgetHeadQuarter::normalizeHeadCode($code);
        if (in_array($normCode, ['A03807', 'A03809', 'A03305'], true)) {
            return true;
        }

        $lowerName = strtolower(trim((string) $name));
        if ($lowerName === '') {
            return false;
        }

        if (preg_match('/\b(p\.?\s*o\.?\s*l|cng)\b/i', $lowerName) === 1) {
            return true;
        }

        return false;
    }

    /**
     * Consolidate any duplicate budget-head rows in the same department into one unique entry per normalized code/name,
     * preferring active/positive balance rows (or preserving the explicitly edited head ID in edit mode).
     *
     * @param  \Illuminate\Support\Collection<int, self>  $heads
     * @return \Illuminate\Support\Collection<int, self>
     */
    public static function consolidateUniqueHeads(\Illuminate\Support\Collection $heads, ?int $preserveHeadId = null): \Illuminate\Support\Collection
    {
        return $heads
            ->groupBy(function (self $h) {
                $codeKey = DepartmentBudgetHeadQuarter::normalizeHeadCode($h->head_code);
                if ($codeKey !== '') {
                    return 'CODE:' . $codeKey;
                }
                return 'NAME:' . strtolower(preg_replace('/\s+/', ' ', trim((string) $h->head_name)));
            })
            ->map(function (\Illuminate\Support\Collection $group) use ($preserveHeadId) {
                if ($preserveHeadId && $group->contains(fn (self $h) => (int) $h->id === $preserveHeadId)) {
                    return $group->first(fn (self $h) => (int) $h->id === $preserveHeadId);
                }
                return $group->sort(function (self $a, self $b) {
                    $aHasBal = ((float) $a->released_balance > 0.009) ? 1 : 0;
                    $bHasBal = ((float) $b->released_balance > 0.009) ? 1 : 0;
                    if ($aHasBal !== $bHasBal) {
                        return $bHasBal <=> $aHasBal;
                    }
                    $qA = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($a->quarter) ?? 0;
                    $qB = DepartmentBudgetHeadQuarter::normalizeQuarterNumber($b->quarter) ?? 0;
                    if ($qA !== $qB) {
                        return $qB <=> $qA;
                    }
                    $cmpTime = ($b->updated_at?->timestamp ?? 0) <=> ($a->updated_at?->timestamp ?? 0);
                    return $cmpTime !== 0 ? $cmpTime : ($b->id <=> $a->id);
                })->first();
            })
            ->filter()
            ->values();
    }

    /**
     * Calculated remaining unreleased ceiling for this head
     */
    public function getUnreleasedCeilingAttribute(): float
    {
        return max(0, (float) $this->original_budget - (float) $this->released_budget);
    }
}
