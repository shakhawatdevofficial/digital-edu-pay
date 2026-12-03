<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DgePaySetting extends Model
{
    protected $table = 'dgp_settings';

    protected $fillable = [
        'id',
        'user_id',
        'base_url',
        'client_id',
        'client_secret_key',
        'client_api_key',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
