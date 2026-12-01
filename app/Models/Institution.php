<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    protected $fillable = [
        'user_id',
        'institution_category_id',
        'plan_id',
        'name',
        'slug',
        'eiin',
        'logo',
        'phone',
        'email',
        'address',
        'student_range',
        'monthly_price',
        'setup_charge',
        'payment_status',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(InstitutionCategory::class, 'institution_category_id');
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
