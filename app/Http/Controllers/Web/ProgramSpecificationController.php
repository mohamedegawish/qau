<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ProgramSpecification;
use Illuminate\Support\Facades\Auth;

class ProgramSpecificationController extends Controller
{
    public function index()
    {
        $departmentId = Auth::user()->department_id;
        $specifications = ProgramSpecification::whereHas('academicProgram', function($q) use ($departmentId) {
            $q->where('department_id', $departmentId);
        })->get();
        
        return view('department-head.specifications.index', compact('specifications'));
    }

    public function create()
    {
        return view('department-head.specifications.create');
    }

    public function edit(ProgramSpecification $specification)
    {
        // Simple authorization check
        if ($specification->academicProgram->department_id !== Auth::user()->department_id) {
            abort(403);
        }
        
        $specification->load(['academicProgram', 'learningOutcomes']);
        return view('department-head.specifications.edit', compact('specification'));
    }
}
