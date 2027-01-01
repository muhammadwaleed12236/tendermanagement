<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class BillSerialNumber extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'company_id',
        'bill_no',
        'serial_no',
        'status',
        'freeze_date',
        'used_in_bill',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'freeze_date' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function scopeFree($query)
    {
        return $query->where('status', 'free');
    }

    public function scopeFrozen($query)
    {
        return $query->where('status', 'frozen');
    }
}
