<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BillItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_id',
        'item_name',
        'unit',
        'quantity',
        'qty_label',
        'unit_price',
        'total_price',
        'item_date',
        'vehicle_type',
        'vehicle_no',
        'fuel_type',
        'premier_rate',
        'diesel_rate',
        'cng_rate',
        'oil_amount',
        'brake_oil_amount',
        'accessories_amount',
        'lubricant_text',
        'lubricant_type',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:3',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
            'item_date' => 'date',
            'premier_rate' => 'decimal:2',
            'diesel_rate' => 'decimal:2',
            'cng_rate' => 'decimal:2',
            'oil_amount' => 'decimal:2',
            'brake_oil_amount' => 'decimal:2',
            'accessories_amount' => 'decimal:2',
        ];
    }

    public function bill(): BelongsTo
    {
        return $this->belongsTo(Bill::class);
    }
}
