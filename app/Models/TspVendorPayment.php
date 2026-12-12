<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TspVendorPayment extends Model
{
    use SoftDeletes;

    protected $table = 'tsp_vendor_payments';
    protected $fillable = ['purchase_id', 'payment_date', 'mode', 'ref_no', 'amount', 'remarks'];
    protected $casts = ['payment_date' => 'date'];
}