<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseReminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'expense_id',
        'module_category',
        'due_date',
        'remind_before_days',
        'remind_at',
        'status',
        'snoozed_until',
        'dismissed_at',
        'dismissed_by',
        'completed_at',
        'last_notified_at',
        'meta',
    ];

    protected $casts = [
        'due_date' => 'date',
        'remind_before_days' => 'boolean',
        'remind_at' => 'datetime',
        'snoozed_until' => 'datetime',
        'dismissed_at' => 'datetime',
        'completed_at' => 'datetime',
        'last_notified_at' => 'datetime',
        'meta' => 'array',
    ];

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function dismissedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dismissed_by');
    }

    /**
     * Automatically create or synchronize a reminder entry whenever an expense is saved.
     */
    public static function syncForExpense(Expense $expense): ?self
    {
        if (!$expense->module_category) {
            return null;
        }

        $meta = $expense->meta ?? [];
        $remindBefore = !empty($meta['remind_before_days']);

        // Paid or cancelled items complete/stop their reminder
        if (in_array($expense->status, ['paid', 'cancelled'], true) || !$expense->due_date) {
            $existing = self::where('expense_id', $expense->id)->first();
            if ($existing && $existing->status !== 'completed') {
                $existing->update([
                    'status' => 'completed',
                    'completed_at' => now(),
                ]);
            }
            return $existing;
        }

        $due = $expense->due_date->copy()->startOfDay();
        $remindAt = $remindBefore ? $due->copy()->subHours(24) : $due->copy();
        $now = Carbon::now();

        $computedStatus = 'pending';
        if ($due->lt($now->copy()->startOfDay())) {
            $computedStatus = 'overdue';
        } elseif ($now->greaterThanOrEqualTo($remindAt)) {
            $computedStatus = 'due';
        }

        $existing = self::where('expense_id', $expense->id)->first();
        if ($existing) {
            // Preserve snooze if still active, or dismissed state unless due date changed
            $nextStatus = $computedStatus;
            $snoozedUntil = $existing->snoozed_until;
            $dismissedAt = $existing->dismissed_at;

            if ($existing->due_date && !$existing->due_date->eq($due)) {
                $snoozedUntil = null;
                $dismissedAt = null;
            } elseif ($existing->status === 'snoozed' && $snoozedUntil && $snoozedUntil->isFuture()) {
                $nextStatus = 'snoozed';
            } elseif ($existing->status === 'dismissed' && $dismissedAt) {
                $nextStatus = 'dismissed';
            }

            $existing->update([
                'module_category' => $expense->module_category,
                'due_date' => $due->toDateString(),
                'remind_before_days' => $remindBefore,
                'remind_at' => $remindAt,
                'status' => $nextStatus,
                'snoozed_until' => $snoozedUntil,
                'dismissed_at' => $dismissedAt,
                'completed_at' => null,
            ]);

            return $existing;
        }

        return self::create([
            'expense_id' => $expense->id,
            'module_category' => $expense->module_category,
            'due_date' => $due->toDateString(),
            'remind_before_days' => $remindBefore,
            'remind_at' => $remindAt,
            'status' => $computedStatus,
        ]);
    }

    /**
     * Evaluate whether this reminder should currently trigger a popup alert.
     */
    public function isTriggerableNow(?Carbon $now = null): bool
    {
        $now = $now ?: Carbon::now();
        if (in_array($this->status, ['completed', 'dismissed'], true)) {
            return false;
        }
        if ($this->status === 'snoozed' && $this->snoozed_until && $this->snoozed_until->gt($now)) {
            return false;
        }
        if (!$this->expense || in_array($this->expense->status, ['paid', 'cancelled'], true)) {
            return false;
        }
        $triggerPoint = $this->remind_before_days
            ? $this->due_date->copy()->startOfDay()->subHours(24)
            : $this->due_date->copy()->startOfDay();

        return $now->greaterThanOrEqualTo($triggerPoint);
    }
}
