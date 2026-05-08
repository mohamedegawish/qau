<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Models\ProgramSpecification;

class SpecificationController extends Controller
{
    public function submit(ProgramSpecification $specification)
    {
        if ($specification->status !== ProgramSpecification::STATUS_DRAFT) {
            return back()->with('error', 'Only draft specifications can be submitted.');
        }

        $specification->update([
            'status'       => ProgramSpecification::STATUS_UNDER_REVIEW,
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Specification submitted for review successfully. It will be reviewed by the administration.');
    }
}
