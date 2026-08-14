<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\FeePayment;
use App\Models\Attendance;
use App\Models\Exam;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        /*
        |--------------------------------------------------------------------------
        | BASIC COUNTS
        |--------------------------------------------------------------------------
        */

        $students = Student::count();

        $teachers = Teacher::count();

        $classes = SchoolClass::count();

        $subjects = Subject::count();

        $exams = Exam::count();


        /*
        |--------------------------------------------------------------------------
        | FEES
        |--------------------------------------------------------------------------
        */

        $totalFeesCollected = FeePayment::sum('amount_paid');


        /*
        |--------------------------------------------------------------------------
        | TODAY'S ATTENDANCE
        |--------------------------------------------------------------------------
        */

        $todayPresent = Attendance::whereDate(
            'attendance_date',
            today()
        )->where('status', 'present')->count();


        $todayAbsent = Attendance::whereDate(
            'attendance_date',
            today()
        )->where('status', 'absent')->count();


        $todayLate = Attendance::whereDate(
            'attendance_date',
            today()
        )->where('status', 'late')->count();


        $todayAttendanceTotal =
            $todayPresent +
            $todayAbsent +
            $todayLate;


        $attendancePercentage = $todayAttendanceTotal > 0
            ? round(($todayPresent / $todayAttendanceTotal) * 100, 1)
            : 0;


        /*
        |--------------------------------------------------------------------------
        | MONTHLY FEE COLLECTION
        |--------------------------------------------------------------------------
        |
        | Only payments from the current year are included.
        |
        */

        $months = [];

        $collections = [];

        $currentYear = now()->year;

        for ($i = 1; $i <= 12; $i++) {

            $months[] = date(
                'M',
                mktime(0, 0, 0, $i, 1)
            );

            $collections[] = FeePayment::whereYear(
                'payment_date',
                $currentYear
            )
                ->whereMonth('payment_date', $i)
                ->sum('amount_paid');
        }


        /*
        |--------------------------------------------------------------------------
        | STUDENTS PER CLASS
        |--------------------------------------------------------------------------
        */

        $classData = SchoolClass::withCount('students')->get();

        $classLabels = [];

        $classStudents = [];

        foreach ($classData as $class) {

            $classLabels[] = $class->name;

            $classStudents[] = $class->students_count;
        }


        /*
        |--------------------------------------------------------------------------
        | RECENT PAYMENTS
        |--------------------------------------------------------------------------
        */

        $recentPayments = FeePayment::with('student')
            ->latest('payment_date')
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RECENT STUDENTS
        |--------------------------------------------------------------------------
        */

        $recentStudents = Student::latest()
            ->take(5)
            ->get();


        /*
        |--------------------------------------------------------------------------
        | RETURN DASHBOARD
        |--------------------------------------------------------------------------
        */

        return view('admin.dashboard', compact(

            'students',
            'teachers',
            'classes',
            'subjects',
            'exams',

            'totalFeesCollected',

            'todayPresent',
            'todayAbsent',
            'todayLate',
            'todayAttendanceTotal',
            'attendancePercentage',

            'months',
            'collections',

            'classLabels',
            'classStudents',

            'recentPayments',
            'recentStudents'

        ));
    }
} 