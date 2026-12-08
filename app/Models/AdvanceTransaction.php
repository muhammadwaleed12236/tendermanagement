<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class AdvanceTransaction extends Model
{
    use HasFactory, SoftDeletes;

    public const TYPE_DEBIT = 'debit';
    public const TYPE_CREDIT = 'credit';

    public const SOURCE_REGISTER = 'advance_register';
    public const SOURCE_RECEIVE_PAYMENT = 'receive_payment';
    public const SOURCE_LEDGER = 'ledger';

    protected $fillable = [
        'advance_no',
        'department_id',
        'company_id',
        'contact_person',
        'contact_no',
        'cost_centre',
        'transaction_type',
        'entry_source',
        'amount',
        'debit_amount',
        'credit_amount',
        'payment_mode',
        'reference_no',
        'transaction_date',
        'description',
        'remarks',
        'idempotency_token',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'debit_amount' => 'decimal:2',
            'credit_amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class, 'company_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function isDebit(): bool
    {
        return $this->transaction_type === self::TYPE_DEBIT || $this->debit_value > $this->credit_value;
    }

    public function isCredit(): bool
    {
        return !$this->isDebit();
    }

    public function getDebitValueAttribute(): float
    {
        if ($this->debit_amount !== null && ((float) $this->debit_amount > 0 || (float) $this->credit_amount > 0)) {
            return round((float) $this->debit_amount, 2);
        }
        return $this->transaction_type === self::TYPE_DEBIT ? round((float) $this->amount, 2) : 0.00;
    }

    public function getCreditValueAttribute(): float
    {
        if ($this->credit_amount !== null && ((float) $this->debit_amount > 0 || (float) $this->credit_amount > 0)) {
            return round((float) $this->credit_amount, 2);
        }
        return $this->transaction_type === self::TYPE_CREDIT ? round((float) $this->amount, 2) : 0.00;
    }

    public function getOutstandingValueAttribute(): float
    {
        return round($this->debit_value - $this->credit_value, 2);
    }

    public function getDisplayContactPersonAttribute(): string
    {
        return $this->contact_person ?: ($this->department?->head_of_department ?: ($this->department?->name ?: '-'));
    }

    public function getDisplayContactNoAttribute(): string
    {
        return $this->contact_no ?: ($this->department?->contact_no ?: '-');
    }

    public function getDisplayCostCentreAttribute(): string
    {
        return $this->cost_centre ?: ($this->department?->code ?: '-');
    }

    public function typeLabel(): string
    {
        return $this->entry_source === self::SOURCE_RECEIVE_PAYMENT || $this->isCredit()
            ? 'Payment (Credit)'
            : 'Advance (Debit)';
    }

    /**
     * Generate unique sequential voucher numbers (ADV-000001 or RCP-000001),
     * scanning soft-deleted rows so numbers are never reused.
     */
    public static function nextVoucherNo(string $prefix = 'ADV'): string
    {
        $prefix = strtoupper(trim($prefix)) === 'RCP' ? 'RCP' : 'ADV';
        $existing = self::withTrashed()
            ->where('advance_no', 'like', $prefix . '-%')
            ->pluck('advance_no');

        $max = 0;
        foreach ($existing as $code) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/', (string) $code, $m)) {
                $num = (int) $m[1];
                if ($num > $max) {
                    $max = $num;
                }
            }
        }

        return $prefix . '-' . str_pad((string) ($max + 1), 6, '0', STR_PAD_LEFT);
    }

    /**
     * Resolve customer display name & associated department metadata cleanly from Department record.
     */
    public static function customerProfile(?Department $dept): array
    {
        if (!$dept) {
            return [
                'id' => null,
                'name' => '-',
                'contact_person' => '-',
                'department' => '-',
                'code' => '-',
                'mobile' => '-',
                'address' => '-',
                'status' => 'inactive',
            ];
        }

        $deptLabel = $dept->cost_center_description ?: $dept->name;

        return [
            'id' => $dept->id,
            'name' => $dept->name,
            'contact_person' => $dept->head_of_department ?: $dept->name,
            'department' => $deptLabel,
            'code' => $dept->code ?: '-',
            'mobile' => $dept->contact_no ?: '-',
            'address' => $dept->city ?: 'Karachi, Pakistan',
            'status' => $dept->status ?: 'active',
        ];
    }

    /**
     * Compute chronological ledger rows with running balance from DB records for a customer/department.
     */
    public static function buildCustomerLedger(int $departmentId, ?string $contactPersonFilter = null, ?string $costCentreFilter = null): array
    {
        $query = self::with(['department', 'creator'])
            ->where('department_id', $departmentId)
            ->orderBy('transaction_date')
            ->orderBy('id');

        if ($contactPersonFilter) {
            $query->where(function ($q) use ($contactPersonFilter) {
                $q->where('contact_person', 'like', '%' . $contactPersonFilter . '%')
                    ->orWhereHas('department', fn ($dq) => $dq->where('head_of_department', 'like', '%' . $contactPersonFilter . '%')->orWhere('name', 'like', '%' . $contactPersonFilter . '%'));
            });
        }
        if ($costCentreFilter) {
            $query->where('cost_centre', $costCentreFilter);
        }

        $transactions = $query->get();

        $runningBalance = 0.0;
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        $rows = [];

        foreach ($transactions as $tx) {
            $debit = $tx->debit_value;
            $credit = $tx->credit_value;
            $totalDebit += $debit;
            $totalCredit += $credit;
            $runningBalance = round($runningBalance + $debit - $credit, 2);

            $rows[] = [
                'model' => $tx,
                'advance_no' => $tx->advance_no ?: ('ADV-' . str_pad((string) $tx->id, 6, '0', STR_PAD_LEFT)),
                'date' => $tx->transaction_date,
                'date_formatted' => $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-',
                'description' => $tx->description,
                'entry_source' => $tx->entry_source,
                'payment_mode' => $tx->payment_mode ?: '-',
                'reference_no' => $tx->reference_no ?: '-',
                'debit' => $debit,
                'credit' => $credit,
                'running_balance' => $runningBalance,
                'created_by' => $tx->creator?->name ?? 'System',
            ];
        }

        return [
            'rows' => $rows,
            'opening_balance' => 0.00,
            'total_debit' => round($totalDebit, 2),
            'total_credit' => round($totalCredit, 2),
            'net_outstanding' => round($totalDebit - $totalCredit, 2),
            'count' => count($rows),
        ];
    }
}
