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
use App\Http\Controllers\SmartMarksController;
use App\Http\Controllers\MarkSheetController;
use App\Http\Controllers\ReportCardController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ChangePasswordController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\RolePermissionController;
use App\Http\Controllers\TwoFactorController;
use App\Http\Controllers\AccountsController;



/*
|--------------------------------------------------------------------------
| Home Route
|--------------------------------------------------------------------------
*/

Route::get('/', function () {

    if(!auth()->check()){
        return redirect ('/login');
    }

    return redirect('/dasboard');
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | MAIN DASHBOARD
    |--------------------------------------------------------------------------
    | Every authenticated role uses the same dashboard.
    | Permissions will control what each user can see/use.
    */

    Route::get('/dashboard', [AdminController::class, 'dashboard'])
        ->name('admin.dashboard');


    /*
    |--------------------------------------------------------------------------
    | ACCOUNTS
    |--------------------------------------------------------------------------
    */
    


    Route::get('/accounts', [AdminController::class, 'dashboard'])
        ->name('accounts.dashboard');




    /*
    |--------------------------------------------------------------------------
    | Roles
    |--------------------------------------------------------------------------
    */

    Route::resource('roles', RoleController::class);


    /*
    |--------------------------------------------------------------------------
    | Two-Factor Authentication
    |--------------------------------------------------------------------------
    */

    Route::get('/profile/2fa', [TwoFactorController::class, 'index'])
        ->name('profile.2fa');

    Route::get('/profile/2fa/setup', [TwoFactorController::class, 'setup'])
        ->name('profile.2fa.setup');

    Route::post('/profile/2fa/enable', [TwoFactorController::class, 'enable'])
        ->name('profile.2fa.enable');

    Route::post('/profile/2fa/disable', [TwoFactorController::class, 'disable'])
        ->name('profile.2fa.disable');


    /*
    |--------------------------------------------------------------------------
    | Students
    |--------------------------------------------------------------------------
    */

    Route::get('/students', [StudentController::class, 'index'])
        ->name('students.index');

    Route::get('/students/create', [StudentController::class, 'create'])
        ->name('students.create');

    Route::post('/students', [StudentController::class, 'store'])
        ->name('students.store');

    Route::get('/students/{student}/edit', [StudentController::class, 'edit'])
        ->name('students.edit');

    Route::put('/students/{student}', [StudentController::class, 'update'])
        ->name('students.update');

    Route::delete('/students/{student}', [StudentController::class, 'destroy'])
        ->name('students.destroy');

    Route::get('/students/{student}', [StudentController::class, 'show'])
        ->name('students.show');


    /*
    |--------------------------------------------------------------------------
    | Classes
    |--------------------------------------------------------------------------
    */

    Route::get('/classes', [SchoolClassController::class, 'index'])
        ->name('classes.index');

    Route::get('/classes/create', [SchoolClassController::class, 'create'])
        ->name('classes.create');

    Route::post('/classes', [SchoolClassController::class, 'store'])
        ->name('classes.store');

    Route::get('/classes/{schoolClass}/edit', [SchoolClassController::class, 'edit'])
        ->name('classes.edit');

    Route::put('/classes/{schoolClass}', [SchoolClassController::class, 'update'])
        ->name('classes.update');

    Route::delete('/classes/{schoolClass}', [SchoolClassController::class, 'destroy'])
        ->name('classes.destroy');


    /*
    |--------------------------------------------------------------------------
    | Teachers
    |--------------------------------------------------------------------------
    */

    Route::get('/teachers', [TeacherController::class, 'index'])
        ->name('teachers.index');

    Route::get('/teachers/create', [TeacherController::class, 'create'])
        ->name('teachers.create');

    Route::post('/teachers', [TeacherController::class, 'store'])
        ->name('teachers.store');

    Route::get('/teachers/{teacher}/edit', [TeacherController::class, 'edit'])
        ->name('teachers.edit');

    Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])
        ->name('teachers.update');

    Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])
        ->name('teachers.destroy');


    /*
    |--------------------------------------------------------------------------
    | Subjects
    |--------------------------------------------------------------------------
    */

    Route::get('/subjects', [SubjectController::class, 'index'])
        ->name('subjects.index');

    Route::get('/subjects/create', [SubjectController::class, 'create'])
        ->name('subjects.create');

    Route::post('/subjects', [SubjectController::class, 'store'])
        ->name('subjects.store');

    Route::get('/subjects/{subject}/edit', [SubjectController::class, 'edit'])
        ->name('subjects.edit');

    Route::put('/subjects/{subject}', [SubjectController::class, 'update'])
        ->name('subjects.update');

    Route::delete('/subjects/{subject}', [SubjectController::class, 'destroy'])
        ->name('subjects.destroy');


    /*
    |--------------------------------------------------------------------------
    | Subject Assignments
    |--------------------------------------------------------------------------
    */

    Route::get('/subject-assignments', [SubjectAssignmentController::class, 'index'])
        ->name('subject-assignments.index');

    Route::get('/subject-assignments/create', [SubjectAssignmentController::class, 'create'])
        ->name('subject-assignments.create');

    Route::post('/subject-assignments', [SubjectAssignmentController::class, 'store'])
        ->name('subject-assignments.store');

    Route::get('/subject-assignments/{subjectAssignment}/edit', [SubjectAssignmentController::class, 'edit'])
        ->name('subject-assignments.edit');

    Route::put('/subject-assignments/{subjectAssignment}', [SubjectAssignmentController::class, 'update'])
        ->name('subject-assignments.update');

    Route::delete('/subject-assignments/{subjectAssignment}', [SubjectAssignmentController::class, 'destroy'])
        ->name('subject-assignments.destroy');


    /*
    |--------------------------------------------------------------------------
    | Fee Payments
    |--------------------------------------------------------------------------
    */

    Route::get('/fees', [FeePaymentController::class, 'index'])
    ->middleware('permission:view_fees')
    ->name('fees.index');

    Route::get('/receipts', [FeePaymentController::class, 'receipts'])
        ->name('receipts.index');

    Route::get('/fees/{payment}/receipt', [FeePaymentController::class, 'receipt'])
        ->name('fees.receipt');

    Route::get('/fees/{student}', [FeePaymentController::class, 'show'])
        ->name('fees.show');

    Route::post('/fees', [FeePaymentController::class, 'store'])
    ->middleware('permission:manage_fees')
    ->name('fees.store');


    /*
    |--------------------------------------------------------------------------
    | Fee Statements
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

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Attendance
    |--------------------------------------------------------------------------
    */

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

    Route::resource('exams', ExamController::class);


    /*
    |--------------------------------------------------------------------------
    | Smart Marks
    |--------------------------------------------------------------------------
    */

    Route::get('/smart-marks', [SmartMarksController::class, 'index'])
        ->name('smart-marks.index');

    Route::post('/smart-marks', [SmartMarksController::class, 'store'])
        ->name('smart-marks.store');

    Route::get('/smart-marks/students/{class}', [SmartMarksController::class, 'getStudents']);

    Route::get('/smart-marks/subjects/{class}', [SmartMarksController::class, 'teacherSubjects']);


    /*
    |--------------------------------------------------------------------------
    | Mark Sheets
    |--------------------------------------------------------------------------
    */

    Route::get('/mark-sheets', [MarkSheetController::class, 'index'])
        ->name('mark-sheets.index');

    Route::post('/mark-sheets/show', [MarkSheetController::class, 'show'])
        ->name('mark-sheets.show');


    /*
    |--------------------------------------------------------------------------
    | Report Cards
    |--------------------------------------------------------------------------
    */

    Route::get('/report-cards', [ReportCardController::class, 'index'])
        ->name('report-cards.index');

    Route::post('/report-cards/generate', [ReportCardController::class, 'generate'])
        ->name('report-cards.generate');

    Route::get('/report-cards/{student}/{exam}', [ReportCardController::class, 'show'])
        ->name('report-cards.show');


    /*
    |--------------------------------------------------------------------------
    | User Management - ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::resource('users', UserManagementController::class)
        ->middleware('role:admin');

    Route::get('/users/{user}/reset-password', [UserManagementController::class, 'resetPassword'])
        ->middleware('role:admin')
        ->name('users.reset-password');

    Route::post('/users/{user}/reset-password', [UserManagementController::class, 'saveResetPassword'])
        ->middleware('role:admin')
        ->name('users.save-reset-password');


    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    Route::get('/change-password', [ChangePasswordController::class, 'index'])
        ->name('change-password');

    Route::post('/change-password', [ChangePasswordController::class, 'update'])
        ->name('change-password.update');


    /*
    |--------------------------------------------------------------------------
    | Permissions - ADMIN ONLY
    |--------------------------------------------------------------------------
    */

    Route::resource('permissions', PermissionController::class)
        ->middleware('role:admin');


    /*
    |--------------------------------------------------------------------------
    | Role Permissions
    |--------------------------------------------------------------------------
    */

    Route::get('/roles/{role}/permissions', [RolePermissionController::class, 'edit'])
        ->middleware('role:admin')
        ->name('roles.permissions.edit');

    Route::put('/roles/{role}/permissions', [RolePermissionController::class, 'update'])
        ->middleware('role:admin')
        ->name('roles.permissions.update');

});


require __DIR__.'/auth.php';