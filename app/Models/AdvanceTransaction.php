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
        'cheque_batch_id',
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
        'attachment_path',
        'attachment_name',
        'idempotency_token',
        'created_by',
        'updated_by',
    ];

    public function chequeBatch(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(ChequeBatch::class, 'cheque_batch_id');
    }

    /**
     * Resolve a clickable link metadata array for a transaction's Reference No. or Cheque Batch.
     */
    public static function resolveReferenceLink(?self $tx): ?array
    {
        if (!$tx) {
            return null;
        }

        if ($tx->cheque_batch_id) {
            $batch = $tx->relationLoaded('chequeBatch') ? $tx->chequeBatch : ChequeBatch::find($tx->cheque_batch_id);
            if ($batch) {
                return [
                    'label' => trim((string) $tx->reference_no) !== '' && $tx->reference_no !== '-' ? $tx->reference_no : $batch->batch_no,
                    'url' => route('cheques.batch.edit', $batch->id),
                    'title' => "Open Cheque Batch {$batch->batch_no} (Billing Summary)",
                    'badge' => 'Cheque Batch',
                ];
            }
        }

        $ref = trim((string) ($tx->reference_no ?? ''));
        if ($ref === '' || $ref === '-') {
            return null;
        }

        if (str_starts_with(strtoupper($ref), 'CHQ-') && ($batch = ChequeBatch::where('batch_no', $ref)->first())) {
            return [
                'label' => $ref,
                'url' => route('cheques.batch.edit', $batch->id),
                'title' => "Open Cheque Batch {$batch->batch_no}",
                'badge' => 'Cheque Batch',
            ];
        }

        if (str_starts_with(strtoupper($ref), 'ADV-') && ($adv = self::where('advance_no', $ref)->first())) {
            return [
                'label' => $ref,
                'url' => route('advance-payments.transactions.show', $adv->id),
                'title' => "View Advance Entry {$adv->advance_no}",
                'badge' => 'Advance Voucher',
            ];
        }

        if (str_starts_with(strtoupper($ref), 'RCP-') && ($rcp = self::where('advance_no', $ref)->first())) {
            return [
                'label' => $ref,
                'url' => route('advance-payments.receive-payment.show', $rcp->id),
                'title' => "View Payment Receipt {$rcp->advance_no}",
                'badge' => 'Payment Receipt',
            ];
        }

        if ($bill = Bill::where('bill_number', $ref)->first()) {
            return [
                'label' => $ref,
                'url' => route('bills.invoice-design', $bill->id),
                'title' => "Open Bill {$bill->bill_number}",
                'badge' => 'Bill',
            ];
        }

        if ($tx->department_id) {
            return [
                'label' => $ref,
                'url' => route('advance-payments.ledger', ['customer_id' => $tx->department_id, 'show_settled' => 1]),
                'title' => 'Open Customer Statement (Ledger) to review or clear',
                'badge' => 'Ledger Ref',
            ];
        }

        return null;
    }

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
        return $this->belongsTo(Company::class, 'company_id')->withTrashed();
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
    public static function buildCustomerLedger(int $departmentId, ?string $contactPersonFilter = null, ?string $costCentreFilter = null, bool $includeSettled = false): array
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

        $transactions = $query->with('chequeBatch:id,batch_no')->get();

        $runningBalance = 0.0;
        $allRows = [];
        $lastSettledIndex = null;

        foreach ($transactions as $tx) {
            $debit = $tx->debit_value;
            $credit = $tx->credit_value;
            $runningBalance = round($runningBalance + $debit - $credit, 2);

            $allRows[] = [
                'model' => $tx,
                'id' => $tx->id,
                'advance_no' => $tx->advance_no ?: ('ADV-' . str_pad((string) $tx->id, 6, '0', STR_PAD_LEFT)),
                'date' => $tx->transaction_date,
                'date_formatted' => $tx->transaction_date ? $tx->transaction_date->format('d-M-Y') : '-',
                'description' => $tx->description,
                'remarks' => $tx->remarks,
                'entry_source' => $tx->entry_source,
                'payment_mode' => $tx->payment_mode ?: '-',
                'reference_no' => $tx->reference_no ?: '-',
                'cheque_batch_id' => $tx->cheque_batch_id,
                'cheque_batch_no' => $tx->chequeBatch?->batch_no,
                'attachment_path' => $tx->attachment_path,
                'attachment_name' => $tx->attachment_name,
                'debit' => $debit,
                'credit' => $credit,
                'running_balance' => $runningBalance,
                'created_by' => $tx->creator?->name ?? 'System',
            ];

            // Mark cycle boundary whenever cumulative running balance cleanly settles at 0.00
            if (abs($runningBalance) < 0.01 && ($debit > 0 || $credit > 0)) {
                $lastSettledIndex = count($allRows) - 1;
            }
        }

        if ($lastSettledIndex !== null) {
            $settledRows = array_slice($allRows, 0, $lastSettledIndex + 1);
            $activeRows = array_slice($allRows, $lastSettledIndex + 1);
        } else {
            $settledRows = [];
            $activeRows = $allRows;
        }

        $displayRows = $includeSettled ? $allRows : $activeRows;
        $totalDebit = round(collect($displayRows)->sum('debit'), 2);
        $totalCredit = round(collect($displayRows)->sum('credit'), 2);
        $netOutstanding = round($totalDebit - $totalCredit, 2);

        $settledDebit = round(collect($settledRows)->sum('debit'), 2);
        $settledCredit = round(collect($settledRows)->sum('credit'), 2);

        return [
            'rows' => $displayRows,
            'opening_balance' => 0.00,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit,
            'net_outstanding' => $netOutstanding,
            'count' => count($displayRows),
            'all_count' => count($allRows),
            'settled_count' => count($settledRows),
            'settled_debit' => $settledDebit,
            'settled_credit' => $settledCredit,
            'show_settled' => $includeSettled,
        ];
    }
}
