<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ErpBackup extends Model
{
    protected $fillable = [
        'name',
        'backup_type',
        'format',
        'file_path',
        'file_size',
        'modules_json',
        'table_count',
        'record_count',
        'includes_files',
        'status',
        'notes',
        'error_message',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'modules_json' => 'array',
            'file_size' => 'integer',
            'table_count' => 'integer',
            'record_count' => 'integer',
            'includes_files' => 'boolean',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function humanSize(): string
    {
        $bytes = (int) $this->file_size;
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }
}
