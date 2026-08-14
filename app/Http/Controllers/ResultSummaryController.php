<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ResultSummaryController extends Controller
{
    public function index()
    {
        $exams = Exam::all();
        $classes = SchoolClass::all();

        return view('admin.results.index', compact('exams','classes'));
    }

    public function process(Request $request)
    {
        $exam = Exam::findOrFail($request->exam_id);

        $class = SchoolClass::findOrFail($request->class_id);

        $students = Student::where('class_id', $class->id)->get();

        $results = [];

        foreach ($students as $student) {

            $marks = ExamResult::where('exam_id', $exam->id)
                        ->where('student_id', $student->id)
                        ->pluck('marks');

            $total = $marks->sum();

            $average = $marks->count() > 0
                        ? round($total / $marks->count(),2)
                        : 0;

            $results[] = [
                'student' => $student,
                'total' => $total,
                'average' => $average
            ];
        }

        return view('admin.results.summary', compact(
            'exam',
            'class',
            'results'
        ));
    }
}