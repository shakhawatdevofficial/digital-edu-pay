<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DashboardPreview extends Model
{
    protected $fillable = [
        'title',
        'description',
        'highlights',
        'image',
    ];

    protected $casts = [
        'highlights' => 'array',
    ];
}
