<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AcademicProgram;
use Illuminate\Support\Facades\Auth;

class DepartmentHeadProgramController extends Controller
{
    public function index()
    {
        $departmentId = Auth::user()->department_id;
        $programs = AcademicProgram::where('department_id', $departmentId)->get();
        return view('department-head.programs.index', compact('programs'));
    }

    public function show(AcademicProgram $program)
    {
        // Simple authorization check
        if ($program->department_id !== Auth::user()->department_id) {
            abort(403);
        }
        
        return view('department-head.programs.show', compact('program'));
    }
}
