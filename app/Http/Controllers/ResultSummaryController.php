<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ExamResult;
use App\Models\ResultSummary;
use Illuminate\Http\Request;

class ResultSummaryController extends Controller
{
    public function index()
    {
        $exams = Exam::all();

        return view('admin.results.index', compact('exams'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'exam_id' => 'required'
        ]);

        $examId = $request->exam_id;

        // Delete previously processed results
        ResultSummary::where('exam_id', $examId)->delete();

        // Get all students who have marks
        $students = ExamResult::where('exam_id', $examId)
            ->select('student_id')
            ->distinct()
            ->get();

        foreach ($students as $student) {

            $results = ExamResult::where('exam_id', $examId)
                ->where('student_id', $student->student_id)
                ->get();

            $total = $results->sum('marks');
            $subjects = $results->count();
            $average = $subjects > 0 ? $total / $subjects : 0;

            // Grade
            if ($average >= 80) {
                $grade = 'A';
            } elseif ($average >= 75) {
                $grade = 'A-';
            } elseif ($average >= 70) {
                $grade = 'B+';
            } elseif ($average >= 65) {
                $grade = 'B';
            } elseif ($average >= 60) {
                $grade = 'B-';
            } elseif ($average >= 55) {
                $grade = 'C+';
            } elseif ($average >= 50) {
                $grade = 'C';
            } elseif ($average >= 45) {
                $grade = 'C-';
            } elseif ($average >= 40) {
                $grade = 'D+';
            } elseif ($average >= 35) {
                $grade = 'D';
            } else {
                $grade = 'E';
            }

            ResultSummary::create([
                'exam_id' => $examId,
                'student_id' => $student->student_id,
                'total' => $total,
                'average' => round($average, 2),
                'grade' => $grade,
            ]);
        }

        // Calculate Positions
        $summaries = ResultSummary::where('exam_id', $examId)
            ->orderByDesc('total')
            ->get();

        $position = 1;

        foreach ($summaries as $summary) {

            $summary->position = $position++;
            $summary->save();

        }

        return back()->with('success', 'Results processed successfully.');
    }
}