<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Todo extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'remarks',
        'priority',
        'status',
        'category',
        'due_date',
        'is_completed',
        'completed_at',
        'completed_by',
        'tender_id',
        'bill_id',
        'company_id',
        'created_by',
        'assigned_to',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'due_date' => 'date',
            'completed_at' => 'datetime',
        ];
    }

    public function tender(): BelongsTo
    {
        return $this->belongsTo(Tender::class);
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function completer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    public function scopeVisibleTo($query, User $user)
    {
        if ($user->isAdmin()) {
            return $query;
        }
        return $query->where(function ($q) use ($user) {
            $q->where('created_by', $user->id)->orWhere('assigned_to', $user->id);
        });
    }

    public function scopePending($query)
    {
        return $query->where('is_completed', false)->where('status', '!=', 'completed');
    }

    public function scopeCompleted($query)
    {
        return $query->where(function ($q) {
            $q->where('status', 'completed')->orWhere('is_completed', true);
        });
    }

    public function scopeOverdue($query)
    {
        return $query->where('status', '!=', 'completed')
            ->where('is_completed', false)
            ->where(function ($q) {
                $q->where('status', 'overdue')
                  ->orWhere(function ($d) {
                      $d->whereNotNull('due_date')->whereDate('due_date', '<', Carbon::today());
                  });
            });
    }

    public function scopeDueToday($query)
    {
        return $query->where('status', '!=', 'completed')
            ->where('is_completed', false)
            ->whereDate('due_date', Carbon::today());
    }

    public function getEffectiveStatusAttribute(): string
    {
        if ($this->status === 'completed' || $this->is_completed) {
            return 'completed';
        }
        if ($this->due_date && $this->due_date->lt(Carbon::today())) {
            return 'overdue';
        }
        if ($this->status === 'in_progress') {
            return 'in_progress';
        }
        if ($this->status === 'overdue' && (!$this->due_date || $this->due_date->gte(Carbon::today()))) {
            return 'pending';
        }
        return 'pending';
    }

    public function getIsOverdueAttribute(): bool
    {
        return $this->effective_status === 'overdue';
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'tender' => 'Tender',
            'billing', 'bill_invoice' => 'Billing',
            'follow_up', 'quotation' => 'Follow-up',
            'tax' => 'Tax',
            'admin', 'cheque_agpr' => 'Admin',
            default => 'General',
        };
    }
}
