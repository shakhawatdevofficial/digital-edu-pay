<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'plan_id',
        'subscription_id',
        'coupon_id',
        'transaction_id',
        'student_range',
        'billing_cycle',
        'subtotal',
        'vat_amount',
        'discount_amount',
        'total_amount',
        'payment_method',
        'status',
        'gateway_response',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'gateway_response' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function coupon()
    {
        return $this->belongsTo(Coupon::class);
    }
}
