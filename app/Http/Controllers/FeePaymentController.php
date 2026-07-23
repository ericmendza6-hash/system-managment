<?php

namespace App\Http\Controllers;

use App\Models\FeePayment;
use App\Models\FeeStructure;
use App\Models\Student;
use Illuminate\Http\Request;

class FeePaymentController extends Controller
{
    // Fee Payments Page
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::when($search, function ($query) use ($search) {
            $query->where('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('admission_no', 'like', "%{$search}%");
        })->get();

        return view('admin.fees.index', compact('students'));
    }

    // Individual Student Fee Page
    public function show(Student $student)
    {
        $feeStructure = FeeStructure::where('class_id', $student->class_id)
            ->latest()
            ->first();

        $totalFee = $feeStructure->total_fee ?? 0;

        $payments = FeePayment::where('student_id', $student->id)
            ->latest()
            ->get();

        $totalPaid = $payments->sum('amount_paid');

        $balance = $totalFee - $totalPaid;

        return view('admin.fees.show', compact(
            'student',
            'payments',
            'totalFee',
            'totalPaid',
            'balance'
        ));
    }

    // Save Payment
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required',
            'total_fee' => 'required|numeric',
            'amount_paid' => 'required|numeric',
            'payment_method' => 'required',
            'payment_date' => 'required|date',
        ]);

        $paid = FeePayment::where('student_id', $request->student_id)
            ->sum('amount_paid');

        $balance = $request->total_fee - ($paid + $request->amount_paid);

        $payment = FeePayment::create([
            'student_id' => $request->student_id,
            'total_fee' => $request->total_fee,
            'amount_paid' => $request->amount_paid,
            'balance' => $balance,
            'payment_method' => $request->payment_method,
            'receipt_no' => 'RCPT-' . date('Y') . '-' . str_pad(FeePayment::count() + 1, 5, '0', STR_PAD_LEFT),
            'payment_date' => $request->payment_date,
            'remarks' => $request->remarks,
        ]);

        return redirect()->route('fees.receipt', $payment->id);
    }

    // Single Receipt
    public function receipt(FeePayment $payment)
    {
        $payment->load('student');

        return view('admin.fees.receipt', compact('payment'));
    }

    // All Receipts
    public function receipts()
    {
        $payments = FeePayment::with('student')
            ->whereHas('student')
            ->latest()
            ->get();

        return view('admin.fees.receipts', compact('payments'));
    }
    public function statements(Request $request)
{
    $search = $request->search;

    $students = Student::when($search, function ($query) use ($search) {
        $query->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('admission_no', 'like', "%{$search}%");
    })
    ->orderBy('first_name')
    ->get();

    return view('admin.fees.statements.index', compact('students', 'search'));
}
public function statement(Student $student)
{
    $payments = FeePayment::where('student_id', $student->id)
        ->latest()
        ->get();

    $feeStructure = FeeStructure::where('class_id', $student->class_id)
        ->latest()
        ->first();

    $totalFee = $feeStructure->total_fee ?? 0;

    $totalPaid = $payments->sum('amount_paid');

    $balance = $totalFee - $totalPaid;

    return view(
        'admin.fees.statements.show',
        compact(
            'student',
            'payments',
            'feeStructure',
            'totalFee',
            'totalPaid',
            'balance'
        )
    );
}
public function downloadStatement(Student $student)
{
    $payments = FeePayment::where('student_id', $student->id)
        ->latest()
        ->get();

    $feeStructure = FeeStructure::where('class_id', $student->class_id)
        ->latest()
        ->first();

    $totalFee = $feeStructure->total_fee ?? 0;

    $totalPaid = $payments->sum('amount_paid');

    $balance = $totalFee - $totalPaid;

    $pdf = Pdf::loadView('admin.fees.statements.pdf', compact(
        'student',
        'payments',
        'feeStructure',
        'totalFee',
        'totalPaid',
        'balance'
    ));

    return $pdf->download(
        'Fee_Statement_'.$student->admission_no.'.pdf'
    );
}
}