<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class MarkSheetController extends Controller
{
    public function index()
    {
        $exams = Exam::where('status', 'Open')->get();
        $classes = SchoolClass::orderBy('class_name')->get();

        return view('admin.marksheets.index', compact('exams', 'classes'));
    }

    public function show(Request $request)
{
    $exams = Exam::where('status', 'Open')->get();
    $classes = SchoolClass::orderBy('class_name')->get();

    $exam = Exam::findOrFail($request->exam_id);
    $class = SchoolClass::findOrFail($request->class_id);

    $students = Student::where('class_id', $class->id)
        ->orderBy('first_name')
        ->get();

    $subjects = Subject::orderBy('subject_name')->get();

    return view('admin.marksheets.index', compact(
        'exams',
        'classes',
        'exam',
        'class',
        'students',
        'subjects'
    ));
}
}