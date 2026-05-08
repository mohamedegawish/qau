<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AcademicProgramController;
use App\Http\Controllers\Api\ProgramSpecificationController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\ProgramCourseController;
use App\Http\Controllers\Api\DepartmentHeadController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    // Super Admin Routes
    Route::middleware('role:super_admin')->prefix('super-admin')->group(function () {
        Route::post('/assign-department-head', [DepartmentHeadController::class, 'assign']);
        Route::apiResource('academic-programs', AcademicProgramController::class)->except(['index', 'show']);
        Route::apiResource('courses', CourseController::class)->except(['index', 'show']);
    });

    // Department Head Routes
    Route::middleware('role:department_head|super_admin')->prefix('department-head')->group(function () {
        Route::apiResource('program-specifications', ProgramSpecificationController::class)->except(['index', 'show']);
        Route::post('/program-courses', [ProgramCourseController::class, 'store']);
        Route::delete('/program-courses/{programCourse}', [ProgramCourseController::class, 'destroy']);
    });

    // Doctor & Shared Routes
    Route::middleware('role:doctor|department_head|super_admin')->group(function () {
        Route::get('/academic-programs', [AcademicProgramController::class, 'index']);
        Route::get('/academic-programs/{academicProgram}', [AcademicProgramController::class, 'show']);
        
        Route::get('/program-specifications', [ProgramSpecificationController::class, 'index']);
        Route::get('/program-specifications/{programSpecification}', [ProgramSpecificationController::class, 'show']);
        
        Route::get('/courses', [CourseController::class, 'index']);
        Route::get('/courses/{course}', [CourseController::class, 'show']);
    });
});
