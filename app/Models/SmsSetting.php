<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SmsSetting extends Model
{
    protected $fillable = [
        'user_id',
        'base_url',
        'api_token',
        'sid',
        'is_active',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
