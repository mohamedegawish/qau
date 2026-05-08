<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Course;
use App\Models\CourseContent;
use App\Models\CourseReport;
use App\Models\CourseSpecification;
use App\Models\Department;
use App\Models\ProgramReport;
use App\Models\ProgramSpecification;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $user       = auth()->user();
        $department = Department::where('head_id', $user->id)->first();

        // ──── Programs (as Department Head) ────
        $programs = AcademicProgram::where('head_id', $user->id)
            ->with(['programSpecification', 'programReports'])
            ->get();

        // ──── Department Courses ────
        $courses = $department
            ? Course::where('department_id', $department->id)
                ->with(['content', 'doctors'])
                ->get()
            : collect();

        // ──── Pending Reviews (course content submitted by doctors) ────
        $pendingReviews = $department
            ? CourseContent::whereIn('course_id', $courses->pluck('id'))
                ->where('status', CourseContent::STATUS_SUBMITTED)
                ->count()
            : 0;

        // ──── Doctors count ────
        $doctors = $department
            ? User::role('doctor')->where('department_id', $department->id)->count()
            : 0;

        // ──── Dual Role: My Courses (as Doctor) ────
        $isDualRole  = $user->hasRole('doctor');
        $myCourses   = collect();
        $courseStats  = [
            'total_assigned'     => 0,
            'completed_specs'    => 0,
            'under_review_specs' => 0,
            'draft_specs'        => 0,
        ];

        if ($isDualRole) {
            $myCourses = $user->courses()
                ->with(['department', 'courseSpecification', 'courseReports'])
                ->get();

            $courseStats = [
                'total_assigned'     => $myCourses->count(),
                'completed_specs'    => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'approved')->count(),
                'under_review_specs' => $myCourses->filter(fn($c) => optional($c->courseSpecification)->status === 'under_review')->count(),
                'draft_specs'        => $myCourses->filter(fn($c) => !$c->courseSpecification || $c->courseSpecification->status === 'draft')->count(),
            ];
        }

        // ──── Report Stats ────
        $programSpecCount = ProgramSpecification::whereIn('academic_program_id', $programs->pluck('id'))->count();
        $programReportCount = ProgramReport::whereIn('academic_program_id', $programs->pluck('id'))->count();
        $courseReportCount = $isDualRole
            ? CourseReport::whereIn('course_id', $myCourses->pluck('id'))->count()
            : 0;

        return view('department-head.dashboard', compact(
            'department', 'programs', 'courses', 'pendingReviews', 'doctors',
            'isDualRole', 'myCourses', 'courseStats',
            'programSpecCount', 'programReportCount', 'courseReportCount'
        ));
    }
}
