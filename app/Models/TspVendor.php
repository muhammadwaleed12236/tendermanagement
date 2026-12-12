<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TspVendor extends Model
{
    use SoftDeletes;

    protected $table = 'tsp_vendors';
    protected $fillable = ['name', 'contact_person', 'contact_no', 'address'];

    public function purchases()
    {
        return $this->hasMany(TspPurchase::class, 'vendor_id');
    }
}