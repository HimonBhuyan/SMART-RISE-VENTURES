<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndustrySector extends Model
{
    protected $fillable = [
        'slug',
        'name',
        'summary',
        'key_challenges',
        'recommended_services',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'key_challenges' => 'array',
            'recommended_services' => 'array',
        ];
    }
}
