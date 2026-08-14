<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\ExamResult;

class SmartMarksController extends Controller
{
    public function index()
    {
        $exams = Exam::where('status', 'Open')
            ->orderBy('assessment_name')
            ->get();

        $classes = SchoolClass::orderBy('class_name')
            ->orderBy('stream')
            ->get();

        $students = collect();

        $subjects = collect();

        return view('admin.smart-marks.index', compact(
            'exams',
            'classes',
            'students',
            'subjects'
        ));
    }

    public function getStudents($class)
    {
        $students = Student::where('class_id', $class)
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return response()->json($students);
    }

    public function teacherSubjects($class)
    {
        if (auth()->user()->role == 'admin') {

            $subjects = Subject::orderBy('subject_name')->get();

        } else {

            $subjects = Subject::join(
                    'subject_assignments',
                    'subjects.id',
                    '=',
                    'subject_assignments.subject_id'
                )
                ->where('subject_assignments.teacher_id', auth()->id())
                ->where('subject_assignments.class_id', $class)
                ->select('subjects.id', 'subjects.subject_name')
                ->distinct()
                ->orderBy('subjects.subject_name')
                ->get();

        }

        return response()->json($subjects);
    }

   public function store(Request $request)
{
    $request->validate([
        'exam_id' => 'required',
        'class_id' => 'required',
        'subject_id' => 'required',
    ]);

    foreach ($request->marks as $studentId => $mark) {

        if ($mark === null || $mark === '') {
            continue;
        }

        \App\Models\ExamResult::updateOrCreate(

            [
                'exam_id' => $request->exam_id,
                'student_id' => $studentId,
                'subject_id' => $request->subject_id,
            ],

            [
                'class_id' => $request->class_id,
                'teacher_id' => auth()->id(),
                'marks' => $mark,
                'remarks' => $request->remarks[$studentId] ?? null,
            ]

        );
    }

    return redirect()
        ->route('smart-marks.index')
        ->with('success', 'Marks saved successfully.');
}
}