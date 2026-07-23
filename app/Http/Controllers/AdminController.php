<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\SchoolClass;
use App\Models\FeePayment;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Dashboard Cards
        $students = Student::count();
        $teachers = Teacher::count();
        $classes = SchoolClass::count();

        $totalFeesCollected = FeePayment::sum('amount_paid');

        // Monthly Fee Collection Chart
        $months = [];
        $collections = [];

        for ($i = 1; $i <= 12; $i++) {

            $months[] = date('M', mktime(0, 0, 0, $i, 1));

            $collections[] = FeePayment::whereMonth('payment_date', $i)
                ->sum('amount_paid');
        }

        // Pie Chart (Students per Class)

        $classData = SchoolClass::withCount('students')->get();

        $classLabels = [];
        $classStudents = [];

        foreach ($classData as $class) {

            $classLabels[] = $class->name;

            $classStudents[] = $class->students_count;
        }

        // Recent Payments

        $recentPayments = FeePayment::with('student')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'students',
            'teachers',
            'classes',
            'totalFeesCollected',
            'months',
            'collections',
            'classLabels',
            'classStudents',
            'recentPayments'
        ));
    }
}