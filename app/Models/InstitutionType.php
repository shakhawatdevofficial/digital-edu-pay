<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionType extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image',
        'icon',
        'color',
        'sort_order',
    ];
}
