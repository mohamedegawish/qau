<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Models\AnnualFacultyPlan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnualPlanController extends Controller
{
    public function index()
    {
        $plans = AnnualFacultyPlan::where('user_id', Auth::id())
            ->orderBy('academic_year', 'desc')
            ->get();
        return view('doctor.annual-plans.index', compact('plans'));
    }

    public function create()
    {
        // Default academic year based on current date
        $year = date('Y') . '-' . (date('Y') + 1);
        
        // Check if plan already exists for this year
        $existing = AnnualFacultyPlan::where('user_id', Auth::id())
            ->where('academic_year', $year)
            ->first();
            
        if ($existing) {
            return redirect()->route('doctor.annual-plans.show', $existing);
        }

        return view('doctor.annual-plans.show', [
            'plan' => new AnnualFacultyPlan(['academic_year' => $year]),
            'isNew' => true
        ]);
    }

    public function show(AnnualFacultyPlan $plan)
    {
        $this->authorizePlan($plan);
        return view('doctor.annual-plans.show', compact('plan'));
    }

    public function update(Request $request, AnnualFacultyPlan $plan)
    {
        $this->authorizePlan($plan);

        if ($plan->status === 'approved' || $plan->status === 'submitted') {
            return back()->with('error', 'Cannot edit a submitted or approved plan.');
        }

        $data = $request->validate([
            'academic_year' => 'required|string',
            'courses_to_teach' => 'nullable|array',
            'courses_to_develop' => 'nullable|array',
            'planned_research' => 'nullable|array',
            'research_funding' => 'nullable|array',
            'university_activities' => 'nullable|array',
            'university_other' => 'nullable|array',
            'community_consultations' => 'nullable|array',
            'community_other' => 'nullable|array',
            'teaching_development' => 'nullable|array',
            'other_development' => 'nullable|array',
            'signatory_name' => 'nullable|string',
            'signatory_date' => 'nullable|date',
        ]);

        $plan->update($data);

        return response()->json(['message' => 'Plan saved as draft successfully.']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'academic_year' => 'required|string',
        ]);

        // Check uniqueness
        $exists = AnnualFacultyPlan::where('user_id', Auth::id())
            ->where('academic_year', $data['academic_year'])
            ->exists();

        if ($exists) {
            return back()->with('error', 'A plan for this academic year already exists.');
        }

        $plan = AnnualFacultyPlan::create([
            'user_id' => Auth::id(),
            'academic_year' => $data['academic_year'],
            'status' => 'draft',
            'courses_to_teach' => [],
            'courses_to_develop' => [],
            'planned_research' => [],
            'research_funding' => [],
            'university_activities' => [],
            'university_other' => [],
            'community_consultations' => [],
            'community_other' => [],
            'teaching_development' => [],
            'other_development' => [],
            'signatory_name' => Auth::user()->name,
            'signatory_date' => now(),
        ]);

        return redirect()->route('doctor.annual-plans.show', $plan);
    }

    public function submit(AnnualFacultyPlan $plan)
    {
        $this->authorizePlan($plan);
        
        $plan->update(['status' => 'submitted']);
        
        return redirect()->route('doctor.annual-plans.index')->with('success', 'Annual plan submitted successfully for review.');
    }

    public function preview(AnnualFacultyPlan $plan)
    {
        $this->authorizePlan($plan);
        return view('doctor.annual-plans.preview', compact('plan'));
    }

    private function authorizePlan(AnnualFacultyPlan $plan)
    {
        if ($plan->user_id !== Auth::id()) {
            abort(403);
        }
    }
}
