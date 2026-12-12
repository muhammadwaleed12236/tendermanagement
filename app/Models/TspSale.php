<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TspSale extends Model
{
    use SoftDeletes;

    protected $table = 'tsp_sales';
    protected $fillable = [
        'sales_no', 'sales_order_no', 'tender_id', 'sales_date',
        'delivery_location', 'supply_terms', 'advance_amount', 'remarks',
        'attachment_path', 'created_by',
    ];

    protected $casts = ['sales_date' => 'date'];

    public function tender() { return $this->belongsTo(Tender::class, 'tender_id'); }
    public function items() { return $this->hasMany(TspSalesItem::class, 'sale_id'); }
    public function receipts() { return $this->hasMany(TspCustomerReceipt::class, 'sale_id'); }

    public function getTotalAmountAttribute(): float
    {
        return (float) $this->items->sum('amount');
    }

    public function getNetReceivableAttribute(): float
    {
        return max(0, $this->total_amount - (float) $this->advance_amount);
    }

    public function getTotalReceivedAttribute(): float
    {
        return (float) $this->receipts->sum('amount');
    }

    public function getRemainingReceivableAttribute(): float
    {
        return max(0, $this->net_receivable - $this->total_received);
    }
}