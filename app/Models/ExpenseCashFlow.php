<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseCashFlow extends Model
{
    use HasFactory;

    protected $fillable = [
        'entry_date',
        'cost_centre',
        'department_id',
        'expense_id',
        'advance_transaction_id',
        'payment_event_key',
        'entry_type',
        'description',
        'credit_amount',
        'debit_amount',
        'payment_source',
        'reference_no',
        'created_by',
    ];

    protected $casts = [
        'entry_date' => 'date',
        'credit_amount' => 'decimal:2',
        'debit_amount' => 'decimal:2',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class, 'expense_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Record a Cash Flow debit or credit entry atomically without duplicates for the given payment event.
     */
    public static function recordExpensePaymentFlow(
        string $entryType,
        Expense $expense,
        float $paidIncrement,
        ?string $entryDate = null,
        ?string $paymentSource = null,
        ?string $referenceNo = null,
        ?string $eventKey = null,
        ?int $userId = null
    ): ?self {
        if ($paidIncrement <= 0) {
            return null;
        }

        if ($eventKey && self::where('payment_event_key', $eventKey)->exists()) {
            return self::where('payment_event_key', $eventKey)->first();
        }

        $type = strtolower($entryType) === 'credit' ? 'credit' : 'debit';
        $meta = $expense->meta ?? [];
        $costCentre = $expense->cost_centre ?: ($expense->department?->code ?: null);

        $descParts = [];
        $descParts[] = "[{$expense->voucher_no}] {$expense->title}";
        if ($expense->payee_name) {
            $descParts[] = $expense->payee_name;
        }
        if ($expense->description) {
            $descParts[] = $expense->description;
        }
        $description = implode(' — ', array_filter($descParts));
        $rounded = round($paidIncrement, 2);

        return self::create([
            'entry_date' => $entryDate ?: ($meta['payment_date'] ?? $expense->expense_date?->toDateString() ?? now()->toDateString()),
            'cost_centre' => $costCentre,
            'department_id' => $expense->department_id,
            'expense_id' => $expense->id,
            'payment_event_key' => $eventKey,
            'entry_type' => $type,
            'description' => $description,
            'credit_amount' => $type === 'credit' ? $rounded : 0.00,
            'debit_amount' => $type === 'debit' ? $rounded : 0.00,
            'payment_source' => $paymentSource ?? $expense->payment_source,
            'reference_no' => $referenceNo ?? ($meta['payment_reference'] ?? null),
            'created_by' => $userId,
        ]);
    }

    /**
     * Record a Cash Flow debit entry atomically without duplicates for the given payment event.
     */
    public static function recordExpensePaymentDebit(
        Expense $expense,
        float $paidIncrement,
        ?string $entryDate = null,
        ?string $paymentSource = null,
        ?string $referenceNo = null,
        ?string $eventKey = null,
        ?int $userId = null
    ): ?self {
        return self::recordExpensePaymentFlow(
            'debit',
            $expense,
            $paidIncrement,
            $entryDate,
            $paymentSource,
            $referenceNo,
            $eventKey,
            $userId
        );
    }

    /**
     * Record a reversal credit when a previously paid expense is cancelled/reversed.
     */
    public static function recordExpenseReversalCredit(Expense $expense, float $amountToReverse, string $reason, ?int $userId = null): ?self
    {
        if ($amountToReverse <= 0) {
            return null;
        }

        return self::create([
            'entry_date' => now()->toDateString(),
            'cost_centre' => $expense->cost_centre ?: ($expense->department?->code ?: null),
            'department_id' => $expense->department_id,
            'expense_id' => $expense->id,
            'payment_event_key' => 'reversal_' . $expense->id . '_' . now()->format('YmdHis'),
            'entry_type' => 'credit',
            'description' => "[REVERSAL {$expense->voucher_no}] {$expense->title} — {$reason}",
            'credit_amount' => round($amountToReverse, 2),
            'debit_amount' => 0.00,
            'payment_source' => $expense->payment_source,
            'reference_no' => $expense->voucher_no,
            'created_by' => $userId,
        ]);
    }

    /**
     * Record a genuine inflow / advance credit entry.
     */
    public static function recordCreditInflow(array $data, ?int $userId = null): self
    {
        $dept = !empty($data['department_id']) ? Department::find($data['department_id']) : null;
        $costCentre = !empty($data['cost_centre']) ? $data['cost_centre'] : ($dept?->code ?? null);

        return self::create([
            'entry_date' => Carbon::parse($data['entry_date'] ?? now())->toDateString(),
            'cost_centre' => $costCentre,
            'department_id' => $dept?->id,
            'entry_type' => 'credit',
            'description' => trim((string) $data['description']),
            'credit_amount' => round((float) $data['amount'], 2),
            'debit_amount' => 0.00,
            'payment_source' => $data['payment_source'] ?? 'Advance / Inflow',
            'reference_no' => $data['reference_no'] ?? null,
            'created_by' => $userId,
        ]);
    }
}
