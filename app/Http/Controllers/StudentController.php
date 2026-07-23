<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Display all students
    public function index(Request $request)
    {
        $search = $request->search;

        $students = Student::where('first_name', 'LIKE', "%$search%")
            ->orWhere('last_name', 'LIKE', "%$search%")
            ->orWhere('admission_no', 'LIKE', "%$search%")
            ->get();

        return view('admin.students.index', compact('students'));
    }

    // Show Add Student form
    public function create()
    {
        $classes = SchoolClass::all();

        return view('admin.students.create', compact('classes'));
    }

    // Save Student
    public function store(Request $request)
    {
        $request->validate([
            'admission_no'   => 'required|unique:students',
            'first_name'     => 'required',
            'last_name'      => 'required',
            'gender'         => 'required',
            'date_of_birth'  => 'required',
            'class_id'       => 'required',
            'parent_phone'   => 'required',
            'email'          => 'nullable|email',
        ]);

        Student::create([
    'admission_no' => $request->admission_no,
    'first_name' => $request->first_name,
    'last_name' => $request->last_name,
    'gender' => $request->gender,
    'date_of_birth' => $request->date_of_birth,
    'class_id' => $request->class_id,
    'class' => SchoolClass::find($request->class_id)->class_name,
    'parent_phone' => $request->parent_phone,
    'email' => $request->email,
    'photo' => $request->photo,
]);

        return redirect()->route('students.index')
            ->with('success', 'Student added successfully.');
    }

    // Show Edit Student
    public function edit(Student $student)
    {
        $classes = SchoolClass::all();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    // Update Student
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'admission_no'   => 'required',
            'first_name'     => 'required',
            'last_name'      => 'required',
            'gender'         => 'required',
            'date_of_birth'  => 'required',
            'class_id'       => 'required',
            'parent_phone'   => 'required',
            'email'          => 'nullable|email',
        ]);

        $student->update([
            'admission_no'  => $request->admission_no,
            'first_name'    => $request->first_name,
            'last_name'     => $request->last_name,
            'gender'        => $request->gender,
            'date_of_birth' => $request->date_of_birth,
            'class_id'      => $request->class_id,
            'parent_phone'  => $request->parent_phone,
            'email'         => $request->email,
            'photo'         => $request->photo,
        ]);

        return redirect()->route('students.index')
            ->with('success', 'Student updated successfully.');
    }

    // Delete Student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')
            ->with('success', 'Student deleted successfully.');
    }
}