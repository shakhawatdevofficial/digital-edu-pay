<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ImpactStat extends Model
{
    protected $fillable = [
        'value',
        'label',
        'icon',
        'color',
        'sort_order',
    ];
}
