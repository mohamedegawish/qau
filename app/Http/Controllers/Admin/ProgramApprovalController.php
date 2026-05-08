<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProgramSpecification;
use App\Models\AcademicProgram;
use App\Http\Requests\Admin\ApproveProgramRequest;
use App\Http\Requests\Admin\RejectProgramRequest;
use Illuminate\Http\Request;

class ProgramApprovalController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'all');

        $query = ProgramSpecification::with([
            'academicProgram.department.head',
            'academicProgram.department.faculty',
        ])->latest('updated_at');

        if ($statusFilter !== 'all') {
            $query->where('status', $statusFilter);
        }

        $specifications = $query->paginate(15)->withQueryString();

        $counts = [
            'all'          => ProgramSpecification::count(),
            'draft'        => ProgramSpecification::where('status', 'draft')->count(),
            'under_review' => ProgramSpecification::where('status', 'under_review')->count(),
            'approved'     => ProgramSpecification::where('status', 'approved')->count(),
            'rejected'     => ProgramSpecification::where('status', 'rejected')->count(),
        ];

        return view('admin.approvals.index', compact('specifications', 'statusFilter', 'counts'));
    }

    public function show(ProgramSpecification $specification)
    {
        $specification->load([
            'academicProgram.department.head',
            'academicProgram.department.faculty.university',
            'learningOutcomes',
            'programLevels',
            'programCourses.course',
        ]);

        return view('admin.approvals.show', compact('specification'));
    }

    public function approve(ApproveProgramRequest $request, ProgramSpecification $specification)
    {
        $specification->update([
            'status'          => ProgramSpecification::STATUS_APPROVED,
            'admin_comments'  => $request->validated()['admin_comments'] ?? null,
            'rejection_reason' => null,
        ]);

        return redirect()
            ->route('admin.approvals.index')
            ->with('success', 'Specification approved successfully.');
    }

    public function reject(RejectProgramRequest $request, ProgramSpecification $specification)
    {
        $data = $request->validated();

        $specification->update([
            'status'           => ProgramSpecification::STATUS_REJECTED,
            'rejection_reason' => $data['rejection_reason'],
            'admin_comments'   => $data['admin_comments'] ?? null,
        ]);

        return redirect()
            ->route('admin.approvals.index')
            ->with('success', 'Specification rejected and rejection reason sent.');
    }

    public function comment(Request $request, ProgramSpecification $specification)
    {
        $request->validate([
            'admin_comments' => ['required', 'string', 'max:2000'],
        ], [
            'admin_comments.required' => 'Comment is required.',
            'admin_comments.max'      => 'Comment must not exceed 2000 characters.',
        ]);

        $specification->update([
            'admin_comments' => $request->admin_comments,
        ]);

        return back()->with('success', 'Comment sent successfully.');
    }
}
