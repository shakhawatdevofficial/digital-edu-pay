<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GeneralSetting extends Model
{
    protected $fillable = [
        'id',
        'site_title',
        'logo',
        'favicon',
        'meta_title',
        'meta_description',
        'meta_keywords',
    ];
}
