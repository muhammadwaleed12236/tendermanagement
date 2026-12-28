<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ChequeAgprEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'import_batch_code',
        'company_name',
        'token_number',
        'document_number',
        'cheque_date',
        'cheque_amount',
        'bill_amount',
        'cost_center',
        'department_name',
        'department_id',
        'agpr_status',
        'matched_bill_id',
        'cheque_batch_id',
        'reconciliation_status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'cheque_date' => 'date',
            'cheque_amount' => 'decimal:2',
            'bill_amount' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function matchedBill(): BelongsTo
    {
        return $this->belongsTo(Bill::class, 'matched_bill_id');
    }

    public function chequeBatch(): BelongsTo
    {
        return $this->belongsTo(ChequeBatch::class, 'cheque_batch_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
