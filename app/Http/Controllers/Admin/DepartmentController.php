<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\User;
use App\Http\Requests\Admin\StoreDepartmentRequest;
use App\Http\Requests\Admin\UpdateDepartmentRequest;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['faculty.university', 'head'])
            ->withCount('academicPrograms')
            ->latest()
            ->paginate(15);

        return view('admin.departments.index', compact('departments'));
    }

    public function create()
    {
        $faculties = Faculty::with('university')->get();
        $departmentHeads = User::role('department_head')->get();

        return view('admin.departments.create', compact('faculties', 'departmentHeads'));
    }

    public function store(StoreDepartmentRequest $request)
    {
        Department::create($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department added successfully.');
    }

    public function show(Department $department)
    {
        $department->load(['faculty.university', 'head', 'academicPrograms.programSpecification']);

        return view('admin.departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $faculties = Faculty::with('university')->get();
        $departmentHeads = User::role('department_head')->get();

        return view('admin.departments.edit', compact('department', 'faculties', 'departmentHeads'));
    }

    public function update(UpdateDepartmentRequest $request, Department $department)
    {
        $department->update($request->validated());

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department data updated successfully.');
    }

    public function destroy(Department $department)
    {
        $department->delete();

        return redirect()
            ->route('admin.departments.index')
            ->with('success', 'Department deleted successfully.');
    }
}
