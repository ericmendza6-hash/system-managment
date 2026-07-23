<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeePayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'total_fee',
        'amount_paid',
        'balance',
        'payment_method',
        'receipt_no',
        'payment_date',
        'remarks',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

}