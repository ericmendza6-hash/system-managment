<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use Illuminate\Http\Request;
use App\Models\SchoolClass;

class TeacherController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $teachers = Teacher::where('first_name','LIKE',"%$search%")
            ->orWhere('last_name','LIKE',"%$search%")
            ->orWhere('employee_no','LIKE',"%$search%")
            ->get();

        return view('admin.teachers.index', compact('teachers'));
    }


public function create()
{
    $classes = SchoolClass::all();

    return view('admin.teachers.create', compact('classes'));
}
    public function store(Request $request)
    {
        $request->validate([
            'employee_no'=>'required|unique:teachers',
            'first_name'=>'required',
            'last_name'=>'required',
            'gender'=>'required',
            'phone'=>'required',
            'subject'=>'required',
        ]);

        Teacher::create($request->all());

        return redirect()->route('teachers.index')
            ->with('success','Teacher added successfully.');
    }
public function edit(Teacher $teacher)
{
    $classes = SchoolClass::all();

    return view('admin.teachers.edit', compact('teacher', 'classes'));
}
    public function update(Request $request, Teacher $teacher)
    {
        $request->validate([
            'employee_no'=>'required',
            'first_name'=>'required',
            'last_name'=>'required',
            'gender'=>'required',
            'phone'=>'required',
            'subject'=>'required',
        ]);

        $teacher->update($request->all());

        return redirect()->route('teachers.index')
            ->with('success','Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->delete();

        return redirect()->route('teachers.index')
            ->with('success','Teacher deleted successfully.');
    }
}