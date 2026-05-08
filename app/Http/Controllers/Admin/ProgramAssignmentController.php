<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicProgram;
use App\Models\User;
use App\Http\Requests\Admin\AssignHeadRequest;
use Illuminate\Http\Request;

class ProgramAssignmentController extends Controller
{
    public function edit(AcademicProgram $program)
    {
        // Only users with department_head role
        $heads = User::role('department_head')->get();
        return view('admin.programs.assign_head', compact('program', 'heads'));
    }

    public function update(AssignHeadRequest $request, AcademicProgram $program)
    {
        $program->update([
            'head_id' => $request->head_id
        ]);

        return redirect()->route('admin.programs.index')->with('success', 'Department head assigned successfully.');
    }
}
