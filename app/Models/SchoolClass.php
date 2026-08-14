<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'class_name',
            'class_teacher',
            'stream',
            'capacity' ,
    ];

    public function students()
    {
        return $this->hasMany(Student::class, 'class_id');
    }
    public function attendances()
{
    return $this->hasMany(Attendance::class, 'class_id');
}
}