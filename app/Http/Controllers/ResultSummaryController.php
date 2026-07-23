<?php

namespace App\Http\Controllers;

use App\Models\Exam;
use App\Models\ResultSummary;
use App\Models\ExamResult;
use App\Models\Student;
use Illuminate\Http\Request;

class ResultSummaryController extends Controller
{
    public function index()
    {
        $exams = Exam::all();

        return view('admin.results.index', compact('exams'));
    }
}