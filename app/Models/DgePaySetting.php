<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DgePaySetting extends Model
{
    protected $table = 'dgp_settings';

    protected $fillable = [
        'id',
        'environment',
        'merchant_name',
        'onboarded_number',
        'pin',
        'merchant_panel_url',
        'client_id',
        'client_secret_key',
        'client_api_key',
        'base_url',
    ];
}
