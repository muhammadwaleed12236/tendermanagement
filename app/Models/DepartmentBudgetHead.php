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

    /**
     * Calculated remaining unreleased ceiling for this head
     */
    public function getUnreleasedCeilingAttribute(): float
    {
        return max(0, (float) $this->original_budget - (float) $this->released_budget);
    }
}
