<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }
}
