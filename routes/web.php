<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\StudentDashboardController;
use App\Http\Controllers\CounsellorDashboardController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\WellbeingSurveyController;
use App\Http\Controllers\Admin\AcademicRecordController;
use App\Http\Controllers\Admin\LmsEngagementController;
use App\Http\Controllers\Admin\FinancialRecordController;
use App\Http\Controllers\CounsellorCaseController;
use App\Http\Controllers\Counsellor\RiskScoreController;
use App\Http\Controllers\Counsellor\AlertController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\StudentAssignmentController;
use App\Http\Controllers\Counsellor\StudentProfileController;
use App\Http\Controllers\Admin\StudentAccountController;
use App\Http\Controllers\Counsellor\StudentSearchController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::middleware(['auth', 'role:student'])
    ->prefix('student')
    ->name('student.')
    ->group(function () {
        Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
        Route::get('/survey', [WellbeingSurveyController::class, 'show'])->name('survey.show');
        Route::post('/survey', [WellbeingSurveyController::class, 'store'])->name('survey.store');
    });

Route::middleware(['auth', 'role:counsellor,admin'])
    ->prefix('counsellor')
    ->name('counsellor.')
    ->group(function () {
        Route::get('/dashboard', [CounsellorDashboardController::class, 'index'])->name('dashboard');
        Route::get('/cases', [CounsellorCaseController::class, 'index'])->name('cases.index');
        Route::post('/cases', [CounsellorCaseController::class, 'store'])->name('cases.store');
        Route::patch('/cases/{case}', [CounsellorCaseController::class, 'update'])->name('cases.update');
        Route::get('/risk', [RiskScoreController::class, 'index'])->name('risk.index');
        Route::post('/risk/recompute', [RiskScoreController::class, 'recomputeAll'])->name('risk.recompute');
        Route::get('/alerts', [AlertController::class, 'index'])->name('alerts.index');
        Route::get('/students/{student}', [StudentProfileController::class, 'show'])->name('students.show');
        Route::get('/students/search', [StudentSearchController::class, 'search'])->name('students.search');
        Route::get('/cases/{case}', [CounsellorCaseController::class, 'show'])->name('cases.show');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/academic-records', [AcademicRecordController::class, 'index'])->name('academic.index');
        Route::post('/academic-records', [AcademicRecordController::class, 'store'])->name('academic.store');

        Route::get('/lms-engagement', [LmsEngagementController::class, 'index'])->name('lms.index');
        Route::post('/lms-engagement', [LmsEngagementController::class, 'store'])->name('lms.store');

        Route::get('/financial-records', [FinancialRecordController::class, 'index'])->name('financial.index');
        Route::post('/financial-records', [FinancialRecordController::class, 'store'])->name('financial.store');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

        Route::get('/users', [UserManagementController::class, 'index'])->name('users.index');
        Route::get('/users/create', [UserManagementController::class, 'create'])->name('users.create');
        Route::post('/users', [UserManagementController::class, 'store'])->name('users.store');
        Route::patch('/users/{user}/deactivate', [UserManagementController::class, 'deactivate'])->name('users.deactivate');
        Route::patch('/users/{user}/reactivate', [UserManagementController::class, 'reactivate'])->name('users.reactivate');

        Route::get('/assignments', [StudentAssignmentController::class, 'index'])->name('assignments.index');
        Route::patch('/assignments/{student}', [StudentAssignmentController::class, 'update'])->name('assignments.update');

        Route::get('/reports/export-csv', [ReportController::class, 'exportCsv'])->name('reports.exportCsv');
        Route::get('/reports/print', [ReportController::class, 'printView'])->name('reports.print');

        Route::get('/students', [StudentAccountController::class, 'index'])->name('students.index');
        Route::get('/students/create', [StudentAccountController::class, 'create'])->name('students.create');
        Route::post('/students', [StudentAccountController::class, 'store'])->name('students.store');
            });