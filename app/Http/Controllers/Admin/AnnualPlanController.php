<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnnualFacultyPlan;
use Illuminate\Http\Request;

class AnnualPlanController extends Controller
{
    public function index(Request $request)
    {
        $query = AnnualFacultyPlan::with(['user.department.faculty']);

        if ($request->year) {
            $query->where('academic_year', $request->year);
        }
        if ($request->status) {
            $query->where('status', $request->status);
        }
        if ($request->department_id) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('department_id', $request->department_id);
            });
        }

        $plans = $query->orderBy('created_at', 'desc')->get();
        
        $years = AnnualFacultyPlan::distinct()->pluck('academic_year');
        $departments = \App\Models\Department::all();

        return view('admin.reports.annual-plans.index', compact('plans', 'years', 'departments'));
    }

    public function show(AnnualFacultyPlan $plan)
    {
        return view('admin.reports.annual-plans.show', compact('plan'));
    }
}
