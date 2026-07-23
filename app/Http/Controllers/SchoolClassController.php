<?php

namespace App\Http\Controllers;

use App\Models\SchoolClass;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $classes = SchoolClass::where('class_name', 'LIKE', "%$search%")
            ->orWhere('stream', 'LIKE', "%$search%")
            ->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_name' => 'required',
            'class_teacher' => 'nullable',
            'stream' => 'nullable',
            'capacity' => 'required|integer',
        ]);

        SchoolClass::create($request->all());

        return redirect()->route('classes.index')
            ->with('success', 'Class added successfully.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return view('admin.classes.edit', compact('schoolClass'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $request->validate([
            'class_name' => 'required',
            'class_teacher' => 'nullable',
            'stream' => 'nullable',
            'capacity' => 'required|integer',
        ]);

        $schoolClass->update($request->all());

        return redirect()->route('classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();

        return redirect()->route('classes.index')
            ->with('success', 'Class deleted successfully.');
    }
}