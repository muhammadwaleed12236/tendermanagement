<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ChequeBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_no',
        'department_id',
        'cost_center',
        'department_name',
        'entry_date',
        'remarks',
        'status',
        'online_fee_per_cheque',
        'previous_os_amount',
        'previous_os_date',
        'cash_advance_amount',
        'cash_advance_date',
        'cash_advance_entries',
        'paid_amount',
        'paid_amount_date',
        'settle_advance',
        'settled_advance_amount',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'entry_date' => 'date',
            'previous_os_date' => 'date',
            'cash_advance_date' => 'date',
            'cash_advance_entries' => 'array',
            'paid_amount_date' => 'date',
            'online_fee_per_cheque' => 'decimal:2',
            'previous_os_amount' => 'decimal:2',
            'cash_advance_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'settle_advance' => 'boolean',
            'settled_advance_amount' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'department_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function cheques(): HasMany
    {
        return $this->hasMany(Cheque::class, 'batch_id')->orderBy('row_order')->orderBy('id');
    }

    public function departmentCopyItems(): HasMany
    {
        return $this->hasMany(Cheque::class, 'batch_id')
            ->where('sheet_type', 'department_copy')
            ->orderBy('row_order')
            ->orderBy('id');
    }

    public function officeRecordItems(): HasMany
    {
        return $this->hasMany(Cheque::class, 'batch_id')
            ->where('sheet_type', 'office_record')
            ->orderBy('row_order')
            ->orderBy('id');
    }

    public function agprEntries(): HasMany
    {
        return $this->hasMany(ChequeAgprEntry::class, 'cheque_batch_id')->orderBy('id');
    }

    /**
     * Normalized list of Cash Advance Payment entries [{amount, date}].
     */
    public function cashAdvanceList(): array
    {
        $entries = is_array($this->cash_advance_entries) ? $this->cash_advance_entries : [];
        $out = [];
        foreach ($entries as $entry) {
            $amt = \App\Services\ChequeReconciliationService::roundRupee((float) ($entry['amount'] ?? 0));
            $date = !empty($entry['date']) ? trim((string) $entry['date']) : null;
            if ($amt > 0 || $date) {
                $out[] = ['amount' => $amt, 'date' => $date];
            }
        }
        if (empty($out) && (float) ($this->cash_advance_amount ?? 0) > 0) {
            $out[] = [
                'amount' => \App\Services\ChequeReconciliationService::roundRupee((float) $this->cash_advance_amount),
                'date' => $this->cash_advance_date?->format('Y-m-d'),
            ];
        }
        return $out;
    }

    public function cashAdvanceTotal(): float
    {
        $sum = 0.0;
        foreach ($this->cashAdvanceList() as $entry) {
            $sum += (float) ($entry['amount'] ?? 0);
        }
        return \App\Services\ChequeReconciliationService::roundRupee($sum);
    }

    public function advanceSettlement()
    {
        return $this->hasOne(AdvanceTransaction::class, 'cheque_batch_id');
    }

    public static function nextBatchNo(): string
    {
        $year = Carbon::now()->format('Y');
        $prefix = "CHQ-{$year}-";
        $existing = self::where('batch_no', 'like', $prefix . '%')->pluck('batch_no');
        $max = 0;
        foreach ($existing as $code) {
            if (preg_match('/^CHQ-\d{4}-(\d+)$/', (string) $code, $m)) {
                $n = (int) $m[1];
                if ($n > $max) $max = $n;
            }
        }
        return $prefix . str_pad((string) ($max + 1), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Compute financial totals for Sheet-1 (Department Copy) or Sheet-2 (Office Record).
     */
    public function sheetSummary(string $sheetType = 'department_copy'): array
    {
        $items = $sheetType === 'office_record' ? $this->officeRecordItems : $this->departmentCopyItems;
        $count = $items->count();
        $chequeAmt = (float) round((float) $items->sum('cheque_amount'), 0, PHP_ROUND_HALF_UP);
        $billAmt = (float) round((float) $items->sum('bill_amount'), 0, PHP_ROUND_HALF_UP);
        $deduction = (float) round((float) $items->sum('total_deduction'), 0, PHP_ROUND_HALF_UP);
        $netPayable = (float) round((float) $items->sum('amount_to_paid_department'), 0, PHP_ROUND_HALF_UP);
        $onlineFee = (float) round($count * 100.0, 0, PHP_ROUND_HALF_UP); // Online Payment (Cheque Fee) Rs. 100 per cheque

        return compact('count', 'chequeAmt', 'billAmt', 'deduction', 'netPayable', 'onlineFee');
    }
}
