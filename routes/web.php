<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\SchoolClassController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SubjectAssignmentController;
use App\Http\Controllers\FeePaymentController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamResultController;
use App\Http\Controllers\MarkSheetController;
use App\Http\Controllers\ResultSummaryController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', function () {

        if (auth()->user()->role == 'admin') {
            return redirect('/admin');
        }

        if (auth()->user()->role == 'student') {
            return redirect('/student');
        }

        return redirect('/');
    })->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Admin Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get('/admin', [AdminController::class, 'dashboard']);

    Route::get('/student', function () {
        return view('student.dashboard');
    });

    /*
    |--------------------------------------------------------------------------
    | Students
    |--------------------------------------------------------------------------
    */

    Route::get('/students', [StudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [StudentController::class, 'create'])->name('students.create');
    Route::post('/students', [StudentController::class, 'store'])->name('students.store');
    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])->name('students.edit');
    Route::put('/students/{student}', [StudentController::class, 'update'])->name('students.update');
    Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('students.destroy');

    /*
    |--------------------------------------------------------------------------
    | Classes
    |--------------------------------------------------------------------------
    */

    Route::get('/classes', [SchoolClassController::class, 'index'])->name('classes.index');
    Route::get('/classes/create', [SchoolClassController::class, 'create'])->name('classes.create');
    Route::post('/classes', [SchoolClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{schoolClass}/edit', [SchoolClassController::class, 'edit'])->name('classes.edit');
    Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])->name('classes.destroy');

    /*
    |--------------------------------------------------------------------------
    | Teachers
    |--------------------------------------------------------------------------
    */

    Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
    Route::get('/teachers/create', [TeacherController::class, 'create'])->name('teachers.create');
    Route::post('/teachers', [TeacherController::class, 'store'])->name('teachers.store');
    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])->name('teachers.edit');
    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teachers.update');
    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teachers.destroy');

    /*
    |--------------------------------------------------------------------------
    | Subjects
    |--------------------------------------------------------------------------
    */

    Route::get('/subjects', [SubjectController::class, 'index'])->name('subjects.index');
    Route::get('/subjects/create', [SubjectController::class, 'create'])->name('subjects.create');
    Route::post('/subjects', [SubjectController::class, 'store'])->name('subjects.store');
    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])->name('subjects.edit');
    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])->name('subjects.update');
    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])->name('subjects.destroy');

    /*
    |--------------------------------------------------------------------------
    | Subject Assignments
    |--------------------------------------------------------------------------
    */

    Route::get('/subject-assignments', [SubjectAssignmentController::class, 'index'])->name('subject-assignments.index');
    Route::get('/subject-assignments/create', [SubjectAssignmentController::class, 'create'])->name('subject-assignments.create');
    Route::post('/subject-assignments', [SubjectAssignmentController::class, 'store'])->name('subject-assignments.store');
    Route::get('/subject-assignments/{subjectAssignment}/edit', [SubjectAssignmentController::class, 'edit'])->name('subject-assignments.edit');
    Route::put('/subject-assignments/{subjectAssignment}', [SubjectAssignmentController::class, 'update'])->name('subject-assignments.update');
    Route::delete('/subject-assignments/{subjectAssignment}', [SubjectAssignmentController::class, 'destroy'])->name('subject-assignments.destroy');

    /*
    |--------------------------------------------------------------------------
    | Fee Payments
    |--------------------------------------------------------------------------
    */

    Route::get('/fees', [FeePaymentController::class, 'index'])->name('fees.index');

    Route::get('/receipts', [FeePaymentController::class, 'receipts'])
    ->name('receipts.index');

    // Receipt Route (must come before {student})
    Route::get('/fees/{payment}/receipt', [FeePaymentController::class, 'receipt'])
        ->name('fees.receipt');

    // Student Fee Details
    Route::get('/fees/{student}', [FeePaymentController::class, 'show'])
        ->name('fees.show');

    // Save Payment
    Route::post('/fees', [FeePaymentController::class, 'store'])
        ->name('fees.store');

    /*
    |--------------------------------------------------------------------------
    | Fee Structure

    |--------------------------------------------------------------------------
    */
Route::get('/fee-statements', [FeePaymentController::class, 'statements'])
    ->name('fee-statements.index');

Route::get('/fee-statements/{student}', [FeePaymentController::class, 'statement'])
    ->name('fee-statements.show');
    Route::get('/fee-statements/{student}/pdf', [FeePaymentController::class, 'downloadStatement'])
    ->name('fee-statements.pdf');

   Route::resource('fee-structures', FeeStructureController::class);

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Attendance
Route::get('/attendance', [AttendanceController::class, 'index'])
    ->name('attendance.index');

Route::get('/attendance/class/{class}', [AttendanceController::class, 'classStudents'])
    ->name('attendance.class');

Route::post('/attendance/save', [AttendanceController::class, 'store'])
    ->name('attendance.store');


    /*
|--------------------------------------------------------------------------
| Examinations
|--------------------------------------------------------------------------
*/

Route::resource('exams', App\Http\Controllers\ExamController::class);

/*
|--------------------------------------------------------------------------
| Marks Entry
|--------------------------------------------------------------------------
*/


Route::get('/exam-results', [ExamResultController::class, 'index'])
    ->name('exam-results.index');

Route::get('/exam-results/create', [ExamResultController::class, 'create'])
    ->name('exam-results.create');

Route::post('/exam-results', [ExamResultController::class, 'store'])
    ->name('exam-results.store');


    Route::get('/mark-sheets', [MarkSheetController::class, 'index'])
    ->name('mark-sheets.index');

Route::post('/mark-sheets', [MarkSheetController::class, 'show'])
    ->name('mark-sheets.show');


    Route::get('/results-processing', [ResultSummaryController::class, 'index'])
    ->name('results.processing');
    Route::post('/results-processing/process', [ResultSummaryController::class, 'process'])
    ->name('results.process');

});

require __DIR__.'/auth.php';