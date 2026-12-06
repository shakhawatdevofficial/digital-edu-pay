<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HowItWork extends Model
{
    protected $fillable = [
        'step_number',
        'icon',
        'title',
        'description',
        'sort_order',
    ];
}
