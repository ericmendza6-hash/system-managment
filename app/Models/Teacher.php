<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    protected $fillable = [
        'employee_no',
        'first_name',
        'last_name',
        'gender',
        'phone',
        'email',
        'subject',
        'assigned_class',
    ];
    public function subjectAssignments()
{
    return $this->hasMany(SubjectAssignment::class);
}
}