<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class EpadAttachment extends Model
{
    protected $table = 'epad_attachments';

    protected $fillable = [
        'epad_id',
        'title',
        'file_name',
        'file_type',
        'file_size',
        'path',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'file_size' => 'integer',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function epad(): BelongsTo
    {
        return $this->belongsTo(Epad::class, 'epad_id');
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) ($this->file_size ?? 0);
        if ($bytes >= 1048576) {
            return number_format($bytes / 1048576, 2) . ' MB';
        }
        if ($bytes >= 1024) {
            return number_format($bytes / 1024, 1) . ' KB';
        }
        return $bytes . ' B';
    }

    public function fileExists(): bool
    {
        return !empty($this->path) && (
            Storage::disk('public')->exists($this->path) ||
            file_exists(public_path('storage/' . $this->path))
        );
    }

    public function isLoi(): bool
    {
        $t = strtolower(trim($this->title ?? ''));
        $f = strtolower(trim($this->file_name ?? ''));
        return str_contains($t, 'letter of intent') || str_contains($t, '(loi)') || $t === 'loi' || str_contains($f, 'loi');
    }
}
