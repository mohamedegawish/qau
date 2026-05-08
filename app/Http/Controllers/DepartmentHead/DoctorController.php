<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\User;

class DoctorController extends Controller
{
    public function index()
    {
        $department = Department::with('faculty.university')
            ->where('head_id', auth()->id())
            ->first();

        if (! $department) {
            return redirect()->route('dh.dashboard')->with('error', 'You have not been assigned as a Department Head yet.');
        }

        $universityId = $department->faculty?->university_id;

        $doctors = User::role('doctor')
            ->when($universityId, function ($query) use ($universityId) {
                $query->whereHas('department.faculty', function ($q) use ($universityId) {
                    $q->where('university_id', $universityId);
                });
            }, function ($query) use ($department) {
                // Fallback if faculty/university missing: same department only
                $query->where('department_id', $department->id);
            })
            ->with(['department.faculty', 'courses'])
            ->orderBy('name')
            ->get();

        $university = $department->faculty?->university;

        return view('department-head.doctors.index', compact('doctors', 'department', 'university'));
    }
}
