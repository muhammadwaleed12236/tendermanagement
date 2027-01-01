<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DepartmentBillingLedgerEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'financial_year',
        'cost_center',
        'short_name',
        'head_of_account',
        'head_description',
        'organization',
        'quarter',
        'description',
        'quantity',
        'rate',
        'vendor_name',
        'tax_info',
        'department_id',
        'company_id',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:2',
            'rate' => 'decimal:2',
        ];
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
