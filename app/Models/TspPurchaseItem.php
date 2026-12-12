<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TspPurchaseItem extends Model
{
    protected $table = 'tsp_purchase_items';
    protected $fillable = ['purchase_id', 'description', 'unit', 'qty', 'rate', 'amount'];
}