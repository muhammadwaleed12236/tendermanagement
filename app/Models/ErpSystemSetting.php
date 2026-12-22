<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpSystemSetting extends Model
{
    protected $fillable = [
        'category',
        'scope_type',
        'module_id',
        'sub_pages_scope',
        'setting_key',
        'setting_value',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'sub_pages_scope' => 'boolean',
        ];
    }
}
