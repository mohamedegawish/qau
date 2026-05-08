<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = AcademicProgram::where('head_id', auth()->id())
            ->with(['department.faculty', 'programSpecification'])
            ->get();

        return view('department-head.programs.index', compact('programs'));
    }
}
