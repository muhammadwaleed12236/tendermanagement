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
        'department_id',
        'company_id',
        'transaction_type',
        'entry_source',
        'amount',
        'transaction_date',
        'description',
        'idempotency_token',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /**
     * Linked customer/department master record (reuses existing Department records).
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    /**
     * Optional linked bidding/operating company for branding & official stamp.
     */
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
        return $this->transaction_type === self::TYPE_DEBIT;
    }

    public function isCredit(): bool
    {
        return $this->transaction_type === self::TYPE_CREDIT;
    }

    public function typeLabel(): string
    {
        return $this->isDebit() ? 'Advance Given (Debit)' : 'Advance Returned (Credit)';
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
        if (!empty($dept->code)) {
            $deptLabel .= ' (' . $dept->code . ')';
        }

        return [
            'id' => $dept->id,
            'name' => $dept->name,
            'contact_person' => $dept->head_of_department ?: '-',
            'department' => $deptLabel,
            'code' => $dept->code ?: '-',
            'mobile' => $dept->contact_no ?: '-',
            'address' => $dept->city ?: '-',
            'status' => $dept->status ?: 'active',
        ];
    }

    /**
     * Compute chronological ledger rows with running balance from DB records for a customer/department.
     */
    public static function buildCustomerLedger(int $departmentId): array
    {
        $rows = self::where('department_id', $departmentId)
            ->orderBy('transaction_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $running = 0.0;
        $totalDebit = 0.0;
        $totalCredit = 0.0;
        $ledgerRows = [];

        foreach ($rows as $tx) {
            $amount = (float) $tx->amount;
            $debit = $tx->isDebit() ? $amount : 0.0;
            $credit = $tx->isCredit() ? $amount : 0.0;

            $running = round($running + $debit - $credit, 2);
            $totalDebit = round($totalDebit + $debit, 2);
            $totalCredit = round($totalCredit + $credit, 2);

            $ledgerRows[] = [
                'model' => $tx,
                'date' => $tx->transaction_date,
                'description' => $tx->description,
                'debit' => $debit,
                'credit' => $credit,
                'running_balance' => $running,
                'entry_source' => $tx->entry_source,
            ];
        }

        return [
            'opening_balance' => 0.0,
            'rows' => $ledgerRows,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'net_outstanding' => round($totalDebit - $totalCredit, 2),
        ];
    }
}
