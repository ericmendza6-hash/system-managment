<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use Illuminate\Http\Request;

class ExamController extends Controller
{
    // Show all assessments
    public function index()
    {
        $exams = Exam::latest()->get();

        return view('admin.exams.index', compact('exams'));
    }

    // Show create form
    public function create()
    {
        return view('admin.exams.create');
    }

    // Save assessment
    public function store(Request $request)
    {
        $request->validate([
            'assessment_name' => 'required',
            'term' => 'required',
            'academic_year' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required',
        ]);

        Exam::create($request->all());

        return redirect()
            ->route('exams.index')
            ->with('success', 'Assessment created successfully.');
    }

    // Edit assessment
    public function edit(Exam $exam)
    {
        return view('admin.exams.edit', compact('exam'));
    }

    // Update assessment
    public function update(Request $request, Exam $exam)
    {
        $request->validate([
            'assessment_name' => 'required',
            'term' => 'required',
            'academic_year' => 'required',
            'start_date' => 'required|date',
            'end_date' => 'required|date',
            'status' => 'required',
        ]);

        $exam->update($request->all());

        return redirect()
            ->route('exams.index')
            ->with('success', 'Assessment updated successfully.');
    }

    // Delete assessment
    public function destroy(Exam $exam)
    {
        $exam->delete();

        return redirect()
            ->route('exams.index')
            ->with('success', 'Assessment deleted successfully.');
    }
}