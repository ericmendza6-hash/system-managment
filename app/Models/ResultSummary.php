<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResultSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'exam_id',
        'student_id',
        'total',
        'average',
        'grade',
        'position',
        'teacher_comment',
        'class_teacher_comment',
        'principal_comment',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function exam()
    {
        return $this->belongsTo(Exam::class);
    }
}