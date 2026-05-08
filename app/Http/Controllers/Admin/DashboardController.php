<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\ProgramSpecification;
use App\Models\User;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\University;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'users_count'        => User::count(),
            'programs_count'     => AcademicProgram::count(),
            'departments_count'  => Department::count(),
            'faculties_count'    => Faculty::count(),
            'universities_count' => University::count(),
            'pending_approvals'  => ProgramSpecification::where('status', 'under_review')->count(),
            'approved_count'     => ProgramSpecification::where('status', 'approved')->count(),
            'rejected_count'     => ProgramSpecification::where('status', 'rejected')->count(),
        ];

        $recent_programs  = AcademicProgram::with('department')->latest()->take(5)->get();
        $recent_users     = User::latest()->take(5)->get();
        $pending_specs    = ProgramSpecification::where('status', 'under_review')
                                ->with('academicProgram.department')
                                ->latest('submitted_at')
                                ->take(5)
                                ->get();

        return view('admin.dashboard', compact('stats', 'recent_programs', 'recent_users', 'pending_specs'));
    }

    public function overview()
    {
        $programs = AcademicProgram::with(['department', 'head'])->withCount('programSpecification')->paginate(10);
        return view('admin.programs.overview', compact('programs'));
    }
}
