<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\AnnualFacultyPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnualPlanController extends Controller
{
    public function index()
    {
        // View plans of doctors in the same department
        $plans = AnnualFacultyPlan::whereHas('user', function($q) {
                $q->where('department_id', Auth::user()->department_id);
            })
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('department-head.annual-plans.index', compact('plans'));
    }

    public function show(AnnualFacultyPlan $plan)
    {
        // Ensure the plan belongs to the same department
        if ($plan->user->department_id !== Auth::user()->department_id) {
            abort(403);
        }
        
        return view('department-head.annual-plans.show', compact('plan'));
    }

    public function approve(Request $request, AnnualFacultyPlan $plan)
    {
        if ($plan->user->department_id !== Auth::user()->department_id) {
            abort(403);
        }

        $plan->update([
            'status' => 'approved',
            'approved_by' => Auth::id(),
            'approved_at' => now(),
            'rejection_reason' => null
        ]);

        return redirect()->route('dh.annual-plans.index')->with('success', 'Plan approved successfully.');
    }

    public function reject(Request $request, AnnualFacultyPlan $plan)
    {
        if ($plan->user->department_id !== Auth::user()->department_id) {
            abort(403);
        }

        $request->validate(['rejection_reason' => 'required|string']);

        $plan->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        return redirect()->route('dh.annual-plans.index')->with('success', 'Plan sent back with rejection comments.');
    }
}
