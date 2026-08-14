<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\SchoolClass;

class ReportCardController extends Controller
{
    public function index()
    {
        $exams = Exam::where('status', 'Open')
            ->orderBy('assessment_name')
            ->get();

        $classes = SchoolClass::orderBy('class_name')
            ->orderBy('stream')
            ->get();

        return view('admin.report-cards.index', compact(
            'exams',
            'classes'
        ));
    }

    public function generate(Request $request)
{
    $request->validate([
        'exam_id' => 'required',
        'class_id' => 'required',
    ]);

    $exam = \App\Models\Exam::findOrFail($request->exam_id);

    $class = \App\Models\SchoolClass::findOrFail($request->class_id);

    $students = \App\Models\Student::where('class_id', $class->id)
        ->orderBy('first_name')
        ->get();

    $subjects = \App\Models\Subject::orderBy('subject_name')->get();

    return view('admin.report-cards.index', [
        'exams' => \App\Models\Exam::where('status', 'Open')->get(),
        'classes' => \App\Models\SchoolClass::orderBy('class_name')->get(),
        'exam' => $exam,
        'class' => $class,
        'students' => $students,
        'subjects' => $subjects,
    ]);
}

    public function show($studentId, $examId)
{
    $student = \App\Models\Student::findOrFail($studentId);

    $exam = \App\Models\Exam::findOrFail($examId);

    $results = \App\Models\ExamResult::where('student_id', $studentId)
        ->where('exam_id', $examId)
        ->with('subject')
        ->get();

    $total = $results->sum('marks');

    $average = $results->count()
        ? round($total / $results->count(), 2)
        : 0;

    return view('admin.report-cards.show', compact(
        'student',
        'exam',
        'results',
        'total',
        'average'
    ));
}
}