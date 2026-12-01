<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'discount_value',
        'plan_id',
        'max_uses',
        'used_count',
        'per_user_limit',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
