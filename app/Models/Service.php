<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'order_number',
        'slug',
        'title',
        'category',
        'tagline',
        'summary',
        'description',
        'scope_items',
        'sla_highlights',
        'sectors',
        'icon_key',
        'image_path',
        'response_time',
        'is_featured',
    ];

    protected function casts(): array
    {
        return [
            'scope_items' => 'array',
            'sla_highlights' => 'array',
            'sectors' => 'array',
            'is_featured' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
