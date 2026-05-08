<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\Department;
use App\Models\Faculty;
use App\Http\Requests\Admin\StoreProgramRequest;
use App\Http\Requests\Admin\UpdateProgramRequest;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = AcademicProgram::with(['department.faculty', 'head', 'programSpecification'])
            ->latest()
            ->get();

        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        $faculties = Faculty::with('departments')->orderBy('id')->get();

        return view('admin.programs.create', compact('faculties'));
    }

    public function store(StoreProgramRequest $request)
    {
        AcademicProgram::create($request->validated());

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Academic program added successfully.');
    }

    public function edit(AcademicProgram $program)
    {
        $faculties = Faculty::with('departments')->orderBy('id')->get();

        return view('admin.programs.edit', compact('program', 'faculties'));
    }

    public function update(UpdateProgramRequest $request, AcademicProgram $program)
    {
        $program->update($request->validated());

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program data updated successfully.');
    }

    public function destroy(AcademicProgram $program)
    {
        $program->delete();

        return redirect()
            ->route('admin.programs.index')
            ->with('success', 'Program deleted successfully.');
    }
}
