<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentFee extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'institution_id',
        'student_id',
        'school_class_id',
        'month',
        'year',
        'base_fee',
        'discount_amount',
        'total_amount',
        'paid_amount',
        'status',
        'payment_method',
        'transaction_id',
        'paid_by_parent_id',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'base_fee' => 'decimal:2',
            'discount_amount' => 'decimal:2',
            'total_amount' => 'decimal:2',
            'paid_amount' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function school()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function paidByParent()
    {
        return $this->belongsTo(User::class, 'paid_by_parent_id');
    }
}
