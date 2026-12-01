<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionType extends Model
{
    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'sort_order',
    ];
}
