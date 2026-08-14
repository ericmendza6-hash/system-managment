<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = [
    'assessment_name',
    'academic_year',
    'term',
    'start_date',
    'end_date',
    'status',
];
}