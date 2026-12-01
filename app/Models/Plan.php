<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'setup_charge',
        'subtitle',
        'is_popular',
        'is_custom',
        'ranges',
        'features',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_popular' => 'boolean',
            'is_custom' => 'boolean',
            'ranges' => 'array',
            'features' => 'array',
        ];
    }
}
