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
    $classes = \App\Models\SchoolClass::orderBy('class_name')->get();

    return view('admin.exams.create', compact('classes'));
}
    // Save assessment
  public function store(Request $request)
{
    $request->validate([
        'assessment_name' => 'required|string|max:255',
        'academic_year'   => 'required|string|max:20',
        'term'            => 'required|string|max:20',
        'start_date'      => 'required|date',
        'end_date'        => 'required|date',
    ]);

    Exam::create([
        'assessment_name' => $request->assessment_name,
        'academic_year'   => $request->academic_year,
        'term'            => $request->term,
        'start_date'      => $request->start_date,
        'end_date'        => $request->end_date,
        'status'          => 'Open',
    ]);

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