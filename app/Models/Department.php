<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'cost_center_description',
        'city',
        'head_of_department',
        'contact_no',
        'budget_allocated',
        'description',
        'status',
        'commission_applicable',
        'commission_type',
        'commission_basis',
        'commission_rate',
        'commission_fixed_amount',
    ];

    protected function casts(): array
    {
        return [
            'budget_allocated' => 'decimal:2',
            'commission_applicable' => 'boolean',
            'commission_rate' => 'decimal:2',
            'commission_fixed_amount' => 'decimal:2',
        ];
    }

    public function releases(): HasMany
    {
        return $this->hasMany(BudgetRelease::class);
    }

    public function budgetHeads(): HasMany
    {
        return $this->hasMany(DepartmentBudgetHead::class);
    }

    public function tenders(): HasMany
    {
        return $this->hasMany(Tender::class);
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    /**
     * Total budget released (Quarterly/Tranches) so far
     */
    public function totalReleasedBudget(): float
    {
        $releases = (float) $this->releases()->sum('amount');
        if ($releases > 0) {
            return $releases;
        }
        $headsReleased = (float) $this->budgetHeads()->sum('released_budget');
        if ($headsReleased > 0) {
            return $headsReleased;
        }
        return (float) ($this->budget_allocated ?? 0);
    }

    /**
     * Total spent across paid bills
     */
    public function totalSpent(): float
    {
        return (float) $this->bills()->where('status', 'paid')->sum('net_amount');
    }

    /**
     * Available balance inside the RELEASED budget limit.
     * Uses budget-head remaining balances when configured, otherwise subtracts active (approved/paid) bills.
     */
    public function availableReleasedBudget(): float
    {
        $heads = $this->relationLoaded('budgetHeads') ? $this->budgetHeads : $this->budgetHeads()->get();
        if ($heads->isNotEmpty()) {
            return $this->releasedBalanceTotal();
        }
        $released = $this->totalReleasedBudget();
        $spent = (float) $this->bills()->whereIn('status', ['approved', 'paid'])->sum('net_amount');
        return (float) max(0, $released - $spent);
    }

    /**
     * Accessor so $department->available_budget always reflects available released budget.
     */
    public function getAvailableBudgetAttribute(): float
    {
        return $this->availableReleasedBudget();
    }

    /**
     * Remaining unspent balance from the overall allocated budget
     */
    public function remainingBudget(): float
    {
        return (float) max(0, $this->budget_allocated - $this->totalSpent());
    }

    /**
     * Remaining unreleased from original total allocated budget
     */
    public function unreleasedBudget(): float
    {
        $allocated = (float) $this->budget_allocated;
        $released = $this->totalReleasedBudget();
        return (float) max(0, $allocated - $released);
    }

    /**
     * Original budget total across budget heads (falls back to budget_allocated).
     */
    public function originalBudgetTotal(): float
    {
        $heads = $this->relationLoaded('budgetHeads') ? $this->budgetHeads : $this->budgetHeads()->get();
        if ($heads->isNotEmpty()) {
            return (float) $heads->sum('original_budget');
        }
        return (float) ($this->budget_allocated ?? 0);
    }

    /**
     * Calculate optional commission based on department configuration.
     */
    public function calculateCommission(float $billAmount, float $chequeAmount = 0.0): array
    {
        if (!$this->commission_applicable) {
            return [
                'applicable' => false,
                'type' => null,
                'basis' => null,
                'rate' => 0.0,
                'amount' => 0.0,
                'status' => 'not_applicable',
            ];
        }

        $type = $this->commission_type === 'fixed' ? 'fixed' : 'percentage';

        if ($type === 'fixed') {
            $fixed = (float) ($this->commission_fixed_amount ?? 0);
            return [
                'applicable' => $fixed > 0,
                'type' => 'fixed',
                'basis' => 'fixed',
                'rate' => $fixed,
                'amount' => round($fixed, 2),
                'status' => $fixed > 0 ? 'calculated' : 'not_applicable',
            ];
        }

        $rate = (float) ($this->commission_rate ?? 0);
        $basis = $this->commission_basis === 'cheque_amount' ? 'cheque_amount' : 'bill_amount';

        if ($rate <= 0) {
            return [
                'applicable' => false,
                'type' => 'percentage',
                'basis' => $basis,
                'rate' => 0.0,
                'amount' => 0.0,
                'status' => 'not_applicable',
            ];
        }

        if ($basis === 'cheque_amount') {
            if ($chequeAmount <= 0) {
                return [
                    'applicable' => true,
                    'type' => 'percentage',
                    'basis' => 'cheque_amount',
                    'rate' => $rate,
                    'amount' => 0.0,
                    'status' => 'pending_cheque',
                ];
            }

            return [
                'applicable' => true,
                'type' => 'percentage',
                'basis' => 'cheque_amount',
                'rate' => $rate,
                'amount' => round(($chequeAmount * $rate) / 100, 2),
                'status' => 'calculated',
            ];
        }

        return [
            'applicable' => true,
            'type' => 'percentage',
            'basis' => 'bill_amount',
            'rate' => $rate,
            'amount' => round(($billAmount * $rate) / 100, 2),
            'status' => 'calculated',
        ];
    }

    /**
     * Released budget total across budget heads (falls back to totalReleasedBudget).
     */
    public function releasedBudgetTotal(): float
    {
        $heads = $this->relationLoaded('budgetHeads') ? $this->budgetHeads : $this->budgetHeads()->get();
        if ($heads->isNotEmpty()) {
            return (float) $heads->sum('released_budget');
        }
        return $this->totalReleasedBudget();
    }

    /**
     * Expenditure total across budget heads plus any unheaded paid bills.
     */
    public function expenditureTotal(): float
    {
        $heads = $this->relationLoaded('budgetHeads') ? $this->budgetHeads : $this->budgetHeads()->get();
        $bills = $this->relationLoaded('bills') ? $this->bills : $this->bills()->get();

        if ($heads->isNotEmpty()) {
            $headsExp = (float) $heads->sum('expenditure');
            $unheadedPaid = (float) $bills->whereNull('budget_head_id')->where('status', 'paid')->sum('net_amount');
            return $headsExp + $unheadedPaid;
        }

        return (float) $bills->where('status', 'paid')->sum('net_amount');
    }

    /**
     * Remaining released budget balance across budget heads (respecting client-provided balance when set).
     */
    public function releasedBalanceTotal(): float
    {
        $heads = $this->relationLoaded('budgetHeads') ? $this->budgetHeads : $this->budgetHeads()->get();
        if ($heads->isNotEmpty()) {
            $headsBal = (float) $heads->sum(fn ($h) => (float) $h->released_balance);
            $bills = $this->relationLoaded('bills') ? $this->bills : $this->bills()->get();
            $unheadedPaid = (float) $bills->whereNull('budget_head_id')->where('status', 'paid')->sum('net_amount');
            return (float) max(0, $headsBal - $unheadedPaid);
        }
        return (float) max(0, $this->releasedBudgetTotal() - $this->expenditureTotal());
    }
}
