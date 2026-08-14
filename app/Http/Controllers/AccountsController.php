<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\FeePayment;

class AccountsController extends Controller
{
    public function dashboard()
    {
        $totalStudents = Student::count();

        $totalFeesCollected = FeePayment::sum('amount_paid');

        $recentPayments = FeePayment::with('student')
            ->latest('payment_date')
            ->take(5)
            ->get();

        return view('admin.accounts.dashboard', compact(
            'totalStudents',
            'totalFeesCollected',
            'recentPayments'
        ));
    }
}