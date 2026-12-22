<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuickAccessButton extends Model
{
    protected $fillable = [
        'user_id',
        'module_key',
        'title',
        'route_name',
        'icon_class',
        'accent_color',
        'sort_order',
        'is_visible',
    ];

    protected function casts(): array
    {
        return [
            'is_visible' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
