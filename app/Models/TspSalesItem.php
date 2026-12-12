<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TspSalesItem extends Model
{
    protected $table = 'tsp_sales_items';
    protected $fillable = ['sale_id', 'description', 'unit', 'qty', 'rate', 'amount'];
}