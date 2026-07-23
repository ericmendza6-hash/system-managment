<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeeStructure extends Model
{
    use HasFactory;

    protected $fillable = [
    'class_id',
    'term',
    'year',
    'amount',      // <-- Add this line
    'tuition_fee',
    'exam_fee',
    'activity_fee',
    'library_fee',
    'ict_fee',
    'transport_fee',
    'boarding_fee',
    'other_fee',
    'total_fee',
];

    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }
}