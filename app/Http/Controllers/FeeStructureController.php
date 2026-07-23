<?php

namespace App\Http\Controllers;

use App\Models\FeeStructure;
use App\Models\SchoolClass;
use Illuminate\Http\Request;

class FeeStructureController extends Controller
{
    public function index()
    {
        $feeStructures = FeeStructure::with('schoolClass')->get();

        return view('admin.fee_structures.index', compact('feeStructures'));
    }

    public function create()
    {
        $classes = SchoolClass::all();

        return view('admin.fee_structures.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'class_id' => 'required',
            'term' => 'required',
            'year' => 'required',
        ]);

        $total =
            $request->tuition_fee +
            $request->exam_fee +
            $request->activity_fee +
            $request->library_fee +
            $request->ict_fee +
            $request->transport_fee +
            $request->boarding_fee +
            $request->other_fee;

        FeeStructure::create([
            'class_id' => $request->class_id,
            'term' => $request->term,
            'year' => $request->year,
            'amount' => $total,
            'tuition_fee' => $request->tuition_fee,
            'exam_fee' => $request->exam_fee,
            'activity_fee' => $request->activity_fee,
            'library_fee' => $request->library_fee,
            'ict_fee' => $request->ict_fee,
            'transport_fee' => $request->transport_fee,
            'boarding_fee' => $request->boarding_fee,
            'other_fee' => $request->other_fee,
            'total_fee' => $total,
        ]);

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure created successfully.');
    }

    public function edit(FeeStructure $feeStructure)
    {
        $classes = SchoolClass::all();

        return view('admin.fee_structures.edit', compact('feeStructure', 'classes'));
    }

    public function update(Request $request, FeeStructure $feeStructure)
    {
        $total =
            $request->tuition_fee +
            $request->exam_fee +
            $request->activity_fee +
            $request->library_fee +
            $request->ict_fee +
            $request->transport_fee +
            $request->boarding_fee +
            $request->other_fee;

        $feeStructure->update([
            'class_id' => $request->class_id,
            'term' => $request->term,
            'year' => $request->year,
            'amount' => $total,
            'tuition_fee' => $request->tuition_fee,
            'exam_fee' => $request->exam_fee,
            'activity_fee' => $request->activity_fee,
            'library_fee' => $request->library_fee,
            'ict_fee' => $request->ict_fee,
            'transport_fee' => $request->transport_fee,
            'boarding_fee' => $request->boarding_fee,
            'other_fee' => $request->other_fee,
            'total_fee' => $total,
        ]);

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure updated successfully.');
    }

    public function destroy(FeeStructure $feeStructure)
    {
        $feeStructure->delete();

        return redirect()->route('fee-structures.index')
            ->with('success', 'Fee structure deleted successfully.');
    }
}