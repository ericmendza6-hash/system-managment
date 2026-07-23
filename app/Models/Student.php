<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'admission_no',
        'first_name',
        'last_name',
        'gender',
        'date_of_birth',
        'class_id',
        'class',
        'parent_phone',
        'email',
        'photo',
    ];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function feePayments()
    {
        return $this->hasMany(FeePayment::class);
    }
    public function attendances()
{
    return $this->hasMany(Attendance::class);
}
}