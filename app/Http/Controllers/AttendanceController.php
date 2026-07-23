<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    // Show attendance page
    public function index()
{
    $classes = SchoolClass::orderBy('class_name')->get();

    $today = date('Y-m-d');

    $present = Attendance::where('attendance_date', $today)
        ->where('status', 'Present')
        ->count();

    $absent = Attendance::where('attendance_date', $today)
        ->where('status', 'Absent')
        ->count();

    $permission = Attendance::where('attendance_date', $today)
        ->where('status', 'Permission')
        ->count();

    return view('admin.attendance.index', compact(
        'classes',
        'present',
        'absent',
        'permission'
    ));
}

    // Load students in selected class
    public function classStudents($class)
    {
        $schoolClass = SchoolClass::findOrFail($class);

        $students = Student::where('class_id', $class)
            ->orderBy('first_name')
            ->get();

        return view('admin.attendance.take', compact(
            'schoolClass',
            'students'
        ));
    }

    // Save attendance
public function store(Request $request)
{
    
    foreach ($request->attendance as $studentId => $status) {

        Attendance::updateOrCreate(

            [
                'student_id' => $studentId,
                'attendance_date' => $request->attendance_date,
            ],

            [
                'class_id' => $request->class_id,
                'status' => $status,
                'remarks' => $request->remarks[$studentId] ?? null,
                'taken_by' => auth()->id(),
            ]

        );
    }

    return redirect()
        ->route('attendance.index')
        ->with('success', 'Attendance recorded successfully.');
}
}