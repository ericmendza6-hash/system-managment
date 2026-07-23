<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\SubjectAssignment;
use Illuminate\Http\Request;

class SubjectAssignmentController extends Controller
{
    public function index()
    {
        $assignments = SubjectAssignment::with([
            'schoolClass',
            'subject',
            'teacher'
        ])->get();

        return view('admin.subject_assignments.index', compact('assignments'));
    }

    public function create()
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view('admin.subject_assignments.create',
            compact('classes','subjects','teachers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id'=>'required',
            'subject_id'=>'required',
            'teacher_id'=>'required',
        ]);

        SubjectAssignment::create($request->all());

        return redirect()->route('subject-assignments.index')
            ->with('success','Subject assigned successfully.');
    }

    public function edit(SubjectAssignment $subjectAssignment)
    {
        $classes = SchoolClass::all();
        $subjects = Subject::all();
        $teachers = Teacher::all();

        return view(
            'admin.subject_assignments.edit',
            compact('subjectAssignment','classes','subjects','teachers')
        );
    }

    public function update(Request $request, SubjectAssignment $subjectAssignment)
    {
        $request->validate([
            'class_id'=>'required',
            'subject_id'=>'required',
            'teacher_id'=>'required',
        ]);

        $subjectAssignment->update($request->all());

        return redirect()->route('subject-assignments.index')
            ->with('success','Assignment updated successfully.');
    }

    public function destroy(SubjectAssignment $subjectAssignment)
    {
        $subjectAssignment->delete();

        return redirect()->route('subject-assignments.index')
            ->with('success','Assignment deleted successfully.');
    }
}