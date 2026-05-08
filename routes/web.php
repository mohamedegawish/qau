<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;

// Admin Namespace
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

// Department Head Namespace
use App\Http\Controllers\DepartmentHead\DashboardController as DeptHeadDashboardController;
use App\Http\Controllers\DepartmentHead\CourseController as DeptHeadCourseController;

// Doctor Namespace
use App\Http\Controllers\Doctor\DashboardController as DoctorDashboardController;

Route::get('/',  [LoginController::class, 'showLoginForm']);
Route::post('/', [LoginController::class, 'login']);

// Auth Routes
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login']);
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// Admin Panel
Route::prefix('admin')->middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/programs-overview', [AdminDashboardController::class, 'overview'])->name('admin.programs.overview');

    // Universities, Faculties, Departments
    Route::resource('universities', App\Http\Controllers\Admin\UniversityController::class, ['as' => 'admin']);
    Route::resource('faculties', App\Http\Controllers\Admin\FacultyController::class, ['as' => 'admin']);
    Route::resource('departments', App\Http\Controllers\Admin\DepartmentController::class, ['as' => 'admin']);

    // Study Programs (Basic Info)
    Route::resource('programs', App\Http\Controllers\Admin\ProgramController::class, ['as' => 'admin']);

    // Assign Department Heads
    Route::get('/programs/{program}/assign-head', [App\Http\Controllers\Admin\ProgramAssignmentController::class, 'edit'])->name('admin.programs.assign-head');
    Route::put('/programs/{program}/assign-head', [App\Http\Controllers\Admin\ProgramAssignmentController::class, 'update'])->name('admin.programs.assign-head.update');

    // Users Management
    Route::resource('users', App\Http\Controllers\Admin\UserController::class, ['as' => 'admin']);
    Route::patch('/users/{user}/toggle-active', [App\Http\Controllers\Admin\UserController::class, 'toggleActive'])->name('admin.users.toggle-active');

    // Roles & Permissions
    Route::resource('roles', App\Http\Controllers\Admin\RoleController::class, ['as' => 'admin']);

    // Program Approvals
    Route::prefix('approvals')->name('admin.approvals.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ProgramApprovalController::class, 'index'])->name('index');
        Route::get('/{specification}', [App\Http\Controllers\Admin\ProgramApprovalController::class, 'show'])->name('show');
        Route::post('/{specification}/approve', [App\Http\Controllers\Admin\ProgramApprovalController::class, 'approve'])->name('approve');
        Route::post('/{specification}/reject', [App\Http\Controllers\Admin\ProgramApprovalController::class, 'reject'])->name('reject');
        Route::post('/{specification}/comment', [App\Http\Controllers\Admin\ProgramApprovalController::class, 'comment'])->name('comment');
    });

    // Reports (Full Page with Filters & Export)
    Route::get('/reports', [App\Http\Controllers\Admin\ReportController::class, 'index'])->name('admin.reports.index');
    Route::get('/reports/export', [App\Http\Controllers\Admin\ReportController::class, 'export'])->name('admin.reports.export');
    Route::get('/reports/pdf/course-spec-official/{course_id}', [App\Http\Controllers\Admin\ReportController::class, 'generatePdf'])->name('admin.reports.pdf.course-spec-official');

    // Annual Faculty Plans (Admin)
    Route::get('/reports/annual-plans', [App\Http\Controllers\Admin\AnnualPlanController::class, 'index'])->name('admin.reports.annual-plans');
    Route::get('/reports/annual-plans/{plan}', [App\Http\Controllers\Admin\AnnualPlanController::class, 'show'])->name('admin.reports.annual-plans.show');

    // Annual Faculty Reports (Admin)
    Route::get('/reports/annual-faculty-reports', [App\Http\Controllers\Admin\AnnualReportController::class, 'index'])->name('admin.annual-reports.index');
    Route::get('/reports/annual-faculty-reports/{annualReport}', [App\Http\Controllers\Admin\AnnualReportController::class, 'show'])->name('admin.annual-reports.show');
    Route::get('/reports/annual-faculty-reports/{annualReport}/pdf', [App\Http\Controllers\Admin\AnnualReportController::class, 'pdf'])->name('admin.annual-reports.pdf');
});

// Shared PDF Routes
Route::middleware(['auth', 'role:super_admin|department_head|doctor'])->group(function () {
    Route::get('/reports/pdf/program-spec/{spec}', [App\Http\Controllers\Admin\ReportController::class, 'programSpecPdf'])->name('admin.reports.pdf.program-spec');
    Route::get('/reports/pdf/program-report/{report}', [App\Http\Controllers\Admin\ReportController::class, 'programReportPdf'])->name('admin.reports.pdf.program-report');
    Route::get('/reports/pdf/course-spec/{spec}', [App\Http\Controllers\Admin\ReportController::class, 'courseSpecPdf'])->name('admin.reports.pdf.course-spec');
    Route::get('/reports/pdf/course-report/{report}', [App\Http\Controllers\Admin\ReportController::class, 'courseReportPdf'])->name('admin.reports.pdf.course-report');
    Route::get('/reports/pdf/annual-plan/{plan}', [App\Http\Controllers\Admin\ReportController::class, 'annualPlanPdf'])->name('admin.reports.pdf.annual-plan');
    
    // Form 12 PDF
    Route::get('/reports/pdf/form12/{course}', [App\Http\Controllers\Doctor\PdfController::class, 'generateCourseSpecification'])->name('pdf.course-specification');
});

// Department Head Panel
Route::prefix('department-head')->middleware(['auth', 'role:department_head'])->name('dh.')->group(function () {
    Route::get('/dashboard', [DeptHeadDashboardController::class, 'index'])->name('dashboard');

    // Programs
    Route::get('/programs', [App\Http\Controllers\DepartmentHead\ProgramController::class, 'index'])->name('programs.index');

    // Courses CRUD + Assign Doctors
    Route::resource('courses', App\Http\Controllers\DepartmentHead\CourseController::class);
    Route::post('courses/{course}/assign-doctors', [App\Http\Controllers\DepartmentHead\CourseController::class, 'assignDoctors'])->name('courses.assign-doctors');

    // Doctors list
    Route::get('/doctors', [App\Http\Controllers\DepartmentHead\DoctorController::class, 'index'])->name('doctors.index');

    // Course Content Approvals
    Route::get('/approvals', [App\Http\Controllers\DepartmentHead\CourseApprovalController::class, 'index'])->name('approvals.index');
    Route::get('/approvals/{course}', [App\Http\Controllers\DepartmentHead\CourseApprovalController::class, 'show'])->name('approvals.show');
    Route::post('/approvals/{course}/review', [App\Http\Controllers\DepartmentHead\CourseApprovalController::class, 'review'])->name('approvals.review');

    // Program Specifications (Form 13)
    Route::get('/specifications/{program}', [App\Http\Controllers\DepartmentHead\ProgramSpecificationController::class, 'show'])->name('specifications.show');
    Route::put('/specifications/{program}', [App\Http\Controllers\DepartmentHead\ProgramSpecificationController::class, 'update'])->name('specifications.update');
    Route::post('/specifications/{program}/submit', [App\Http\Controllers\DepartmentHead\ProgramSpecificationController::class, 'submit'])->name('specifications.submit');
    Route::get('/specifications/{program}/preview', [App\Http\Controllers\DepartmentHead\ProgramSpecificationController::class, 'preview'])->name('specifications.preview');

    // Program Reports (Form 15)
    Route::get('/reports/{program}', [App\Http\Controllers\DepartmentHead\ProgramReportController::class, 'show'])->name('reports.show');
    Route::put('/reports/{program}', [App\Http\Controllers\DepartmentHead\ProgramReportController::class, 'update'])->name('reports.update');
    Route::post('/reports/{program}/submit', [App\Http\Controllers\DepartmentHead\ProgramReportController::class, 'submit'])->name('reports.submit');
    Route::get('/reports/{program}/preview', [App\Http\Controllers\DepartmentHead\ProgramReportController::class, 'preview'])->name('reports.preview');

    // ──── Dual Role: My Courses (as Doctor) ────
    Route::get('/my-courses', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'index'])->name('my-courses.index');
    Route::get('/my-courses/{course}/specification', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'showSpecification'])->name('my-courses.specification');
    Route::post('/my-courses/{course}/specification', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'updateSpecification'])->name('my-courses.specification.update');
    Route::post('/my-courses/{course}/specification/submit', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'submitSpecification'])->name('my-courses.specification.submit');
    Route::get('/my-courses/{course}/report', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'showReport'])->name('my-courses.report');
    Route::post('/my-courses/{course}/report', [App\Http\Controllers\DepartmentHead\MyCourseController::class, 'updateReport'])->name('my-courses.report.update');

    // Annual Plans (DH Approval for department doctors)
    Route::get('/annual-plans', [App\Http\Controllers\DepartmentHead\AnnualPlanController::class, 'index'])->name('annual-plans.index');
    Route::get('/annual-plans/{plan}', [App\Http\Controllers\DepartmentHead\AnnualPlanController::class, 'show'])->name('annual-plans.show');
    Route::post('/annual-plans/{plan}/approve', [App\Http\Controllers\DepartmentHead\AnnualPlanController::class, 'approve'])->name('annual-plans.approve');
    Route::post('/annual-plans/{plan}/reject', [App\Http\Controllers\DepartmentHead\AnnualPlanController::class, 'reject'])->name('annual-plans.reject');

    // ──── Dual Role: My Annual Report (DH acting as doctor) ────
    Route::get('/my-annual-report', [App\Http\Controllers\Doctor\AnnualReportController::class, 'index'])->name('my-annual-report.index');
    Route::get('/my-annual-report/create', [App\Http\Controllers\Doctor\AnnualReportController::class, 'create'])->name('my-annual-report.create');
    Route::post('/my-annual-report', [App\Http\Controllers\Doctor\AnnualReportController::class, 'store'])->name('my-annual-report.store');
    Route::get('/my-annual-report/{annualReport}', [App\Http\Controllers\Doctor\AnnualReportController::class, 'show'])->name('my-annual-report.show');
    Route::put('/my-annual-report/{annualReport}', [App\Http\Controllers\Doctor\AnnualReportController::class, 'update'])->name('my-annual-report.update');
    Route::post('/my-annual-report/{annualReport}/submit', [App\Http\Controllers\Doctor\AnnualReportController::class, 'submit'])->name('my-annual-report.submit');
    Route::get('/my-annual-report/{annualReport}/pdf', [App\Http\Controllers\Doctor\AnnualReportController::class, 'pdf'])->name('my-annual-report.pdf');
});

// Doctor Panel
Route::prefix('doctor')->name('doctor.')->middleware(['auth', 'role:doctor'])->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Doctor\DashboardController::class, 'index'])->name('dashboard');
    
    // Courses
    Route::get('/courses', [App\Http\Controllers\Doctor\CourseController::class, 'index'])->name('courses.index');
    
    // Course Specifications
    Route::get('/specifications', [App\Http\Controllers\Doctor\CourseSpecificationController::class, 'index'])->name('specifications.index');
    Route::get('/specifications/{course}', [App\Http\Controllers\Doctor\CourseSpecificationController::class, 'show'])->name('specifications.show');
    Route::post('/specifications/{course}/update', [App\Http\Controllers\Doctor\CourseSpecificationController::class, 'update'])->name('specifications.update');
    Route::post('/specifications/{course}/submit', [App\Http\Controllers\Doctor\CourseSpecificationController::class, 'submit'])->name('specifications.submit');
    Route::get('/specifications/{course}/preview', [App\Http\Controllers\Doctor\CourseSpecificationController::class, 'preview'])->name('specifications.preview');
    
    // Course Reports
    Route::get('/reports', [App\Http\Controllers\Doctor\CourseReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/{course}', [App\Http\Controllers\Doctor\CourseReportController::class, 'show'])->name('reports.show');
    Route::post('/reports/{course}/update', [App\Http\Controllers\Doctor\CourseReportController::class, 'update'])->name('reports.update');
    Route::post('/reports/{course}/submit', [App\Http\Controllers\Doctor\CourseReportController::class, 'submit'])->name('reports.submit');
    Route::get('/reports/{course}/preview', [App\Http\Controllers\Doctor\CourseReportController::class, 'preview'])->name('reports.preview');

    // Annual Faculty Plans
    Route::get('/annual-plans', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'index'])->name('annual-plans.index');
    Route::get('/annual-plans/create', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'create'])->name('annual-plans.create');
    Route::post('/annual-plans', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'store'])->name('annual-plans.store');
    Route::get('/annual-plans/{plan}', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'show'])->name('annual-plans.show');
    Route::put('/annual-plans/{plan}', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'update'])->name('annual-plans.update');
    Route::post('/annual-plans/{plan}/submit', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'submit'])->name('annual-plans.submit');
    Route::get('/annual-plans/{plan}/preview', [App\Http\Controllers\Doctor\AnnualPlanController::class, 'preview'])->name('annual-plans.preview');

    // Annual Faculty Reports
    Route::get('/annual-reports', [App\Http\Controllers\Doctor\AnnualReportController::class, 'index'])->name('annual-reports.index');
    Route::get('/annual-reports/create', [App\Http\Controllers\Doctor\AnnualReportController::class, 'create'])->name('annual-reports.create');
    Route::post('/annual-reports', [App\Http\Controllers\Doctor\AnnualReportController::class, 'store'])->name('annual-reports.store');
    Route::get('/annual-reports/{annualReport}', [App\Http\Controllers\Doctor\AnnualReportController::class, 'show'])->name('annual-reports.show');
    Route::put('/annual-reports/{annualReport}', [App\Http\Controllers\Doctor\AnnualReportController::class, 'update'])->name('annual-reports.update');
    Route::post('/annual-reports/{annualReport}/submit', [App\Http\Controllers\Doctor\AnnualReportController::class, 'submit'])->name('annual-reports.submit');
    Route::get('/annual-reports/{annualReport}/pdf', [App\Http\Controllers\Doctor\AnnualReportController::class, 'pdf'])->name('annual-reports.pdf');
});
