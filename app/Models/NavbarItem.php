<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NavbarItem extends Model
{
    protected $fillable = [
        'label',
        'url',
        'is_active_pill',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active_pill' => 'boolean',
        ];
    }
}
