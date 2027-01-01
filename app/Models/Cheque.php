<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cheque extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'sheet_type',
        'department_id',
        'bill_id',
        'combined_bill_ids',
        'matched_bill_numbers',
        'agpr_entry_id',
        'cost_center',
        'department_name',
        'company_name',
        'token_number',
        'document_number',
        'cheque_date',
        'agpr_status',
        'tax_mode',
        'sst_deduction_mode',
        'cheque_amount',
        'bill_amount',
        'gst_amount',
        'itax_amount',
        'itax_5_5_amount',
        'itax_15_amount',
        'sst_amount',
        'sst_difference',
        'vendor_gst_difference',
        'agpr_purchased_gst',
        'agpr_purchased_itax',
        'agpr_repaired_sst',
        'agpr_repaired_itax',
        'xyz_commission',
        'our_commission',
        'other_commission',
        'agpr_commission',
        'dept_commission',
        'contractor_commission',
        'ao_commission',
        'vendor_dept_comm_rate',
        'agpr_comm_rate',
        'dept_comm_rate',
        'contractor_comm_rate',
        'other_comm_rate',
        'vendor_comm_rate',
        'ao_comm_rate',
        'commission_breakdown',
        'total_deduction',
        'amount_to_paid_department',
        'online_fee',
        'row_order',
        'vendor_profit',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'cheque_date' => 'date',
            'combined_bill_ids' => 'array',
            'cheque_amount' => 'decimal:2',
            'bill_amount' => 'decimal:2',
            'gst_amount' => 'decimal:2',
            'itax_amount' => 'decimal:2',
            'itax_5_5_amount' => 'decimal:2',
            'itax_15_amount' => 'decimal:2',
            'sst_amount' => 'decimal:2',
            'sst_difference' => 'decimal:2',
            'vendor_gst_difference' => 'decimal:2',
            'agpr_purchased_gst' => 'decimal:2',
            'agpr_purchased_itax' => 'decimal:2',
            'agpr_repaired_sst' => 'decimal:2',
            'agpr_repaired_itax' => 'decimal:2',
            'xyz_commission' => 'decimal:2',
            'our_commission' => 'decimal:2',
            'other_commission' => 'decimal:2',
            'agpr_commission' => 'decimal:2',
            'dept_commission' => 'decimal:2',
            'contractor_commission' => 'decimal:2',
            'ao_commission' => 'decimal:2',
            'vendor_dept_comm_rate' => 'decimal:2',
            'agpr_comm_rate' => 'decimal:2',
            'dept_comm_rate' => 'decimal:2',
            'contractor_comm_rate' => 'decimal:2',
            'other_comm_rate' => 'decimal:2',
            'vendor_comm_rate' => 'decimal:2',
            'ao_comm_rate' => 'decimal:2',
            'commission_breakdown' => 'array',
            'total_deduction' => 'decimal:2',
            'amount_to_paid_department' => 'decimal:2',
            'online_fee' => 'decimal:2',
            'vendor_profit' => 'decimal:2',
        ];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(ChequeBatch::class, 'batch_id');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }

    /**
     * All bill IDs settled by this cheque row (supports single 1:1 and multi-bill Combined matches).
     *
     * @return array<int, int>
     */
    public function linkedBillIds(): array
    {
        $ids = [];
        if ($this->bill_id) {
            $ids[] = (int) $this->bill_id;
        }
        if (is_array($this->combined_bill_ids)) {
            foreach ($this->combined_bill_ids as $bid) {
                if ((int) $bid > 0) {
                    $ids[] = (int) $bid;
                }
            }
        }
        return array_values(array_unique($ids));
    }

    public function agprEntry(): BelongsTo
    {
        return $this->belongsTo(ChequeAgprEntry::class, 'agpr_entry_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
