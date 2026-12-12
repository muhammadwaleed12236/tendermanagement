<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TspPurchase extends Model
{
    use SoftDeletes;

    protected $table = 'tsp_purchases';
    protected $fillable = [
        'purchase_no', 'tender_id', 'vendor_id', 'purchase_date',
        'vendor_invoice_no', 'invoice_date', 'payment_terms', 'remarks',
        'attachment_path', 'created_by',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'invoice_date' => 'date',
    ];

    public function tender() { return $this->belongsTo(Tender::class, 'tender_id'); }
    public function vendor() { return $this->belongsTo(TspVendor::class, 'vendor_id'); }
    public function items() { return $this->hasMany(TspPurchaseItem::class, 'purchase_id'); }
    public function payments() { return $this->hasMany(TspVendorPayment::class, 'purchase_id'); }

    public function getTotalAmountAttribute(): float
    {
        return (float) $this->items->sum('amount');
    }

    public function getTotalPaidAttribute(): float
    {
        return (float) $this->payments->sum('amount');
    }

    public function getRemainingPayableAttribute(): float
    {
        return max(0, $this->total_amount - $this->total_paid);
    }
}