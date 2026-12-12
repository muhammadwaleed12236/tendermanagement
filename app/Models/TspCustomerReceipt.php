<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TspCustomerReceipt extends Model
{
    use SoftDeletes;

    protected $table = 'tsp_customer_receipts';
    protected $fillable = ['sale_id', 'receipt_date', 'mode', 'ref_no', 'amount', 'remarks'];
    protected $casts = ['receipt_date' => 'date'];
}