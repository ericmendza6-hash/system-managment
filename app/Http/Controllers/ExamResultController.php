<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ExamResult;
use Illuminate\Http\Request;

class ExamResultController extends Controller
{
    // Marks Entry Home
    public function index()
    {
        $exams = Exam::where('status', 'Open')->get();
        $classes = SchoolClass::orderBy('class_name')->get();
        $subjects = Subject::orderBy('subject_name')->get();

        return view('admin.exam-results.index', compact(
            'exams',
            'classes',
            'subjects'
        ));
    }

    // Load Students
    public function create(Request $request)
    {
        $request->validate([
            'exam_id' => 'required',
            'class_id' => 'required',
            'subject_id' => 'required',
        ]);

        $exam = Exam::findOrFail($request->exam_id);

        $schoolClass = SchoolClass::findOrFail($request->class_id);

        $subject = Subject::findOrFail($request->subject_id);

        $students = Student::where('class_id', $request->class_id)
            ->orderBy('first_name')
            ->get();

        return view('admin.exam-results.create', compact(
            'exam',
            'schoolClass',
            'subject',
            'students'
        ));
    }

    // Save Marks
    public function store(Request $request)
    {
        foreach ($request->marks as $studentId => $mark) {

            ExamResult::updateOrCreate(

                [
                    'exam_id' => $request->exam_id,
                    'student_id' => $studentId,
                    'subject_id' => $request->subject_id,
                ],

                [
                    'teacher_id' => auth()->id(),
                    'marks' => $mark,
                    'remarks' => $request->remarks[$studentId] ?? null,
                ]

            );
        }

        return redirect()
            ->route('exam-results.index')
            ->with('success', 'Marks saved successfully.');
    }
}