<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpBackupSchedule extends Model
{
    protected $fillable = [
        'name',
        'backup_type',
        'frequency',
        'run_time',
        'storage_location',
        'retention_days',
        'zip_compression',
        'run_in_background',
        'notify_success',
        'notify_failure',
        'is_active',
        'last_run_at',
        'next_run_at',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'retention_days' => 'integer',
            'zip_compression' => 'boolean',
            'run_in_background' => 'boolean',
            'notify_success' => 'boolean',
            'notify_failure' => 'boolean',
            'is_active' => 'boolean',
            'last_run_at' => 'datetime',
            'next_run_at' => 'datetime',
        ];
    }
}
