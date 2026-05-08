<?php

namespace App\Http\Controllers\DepartmentHead;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentHead\ReviewCourseContentRequest;
use App\Models\Course;
use App\Models\CourseContent;
use App\Models\Department;

class CourseApprovalController extends Controller
{
    private function getDepartment()
    {
        $department = Department::where('head_id', auth()->id())->first();
        abort_unless($department, 403, 'You have not been assigned as a department head yet.');
        return $department;
    }

    public function index()
    {
        $department = $this->getDepartment();
        $status     = request('status');

        $query = Course::where('department_id', $department->id)
            ->with(['courseSpecification', 'doctors'])
            ->whereHas('courseSpecification', function($q) {
                $q->where('status', '!=', 'draft');
            });

        if ($status) {
            // Map 'submitted' tab to 'under_review' status in CourseSpecification
            $dbStatus = ($status === 'submitted') ? 'under_review' : $status;
            $query->whereHas('courseSpecification', fn($q) => $q->where('status', $dbStatus));
        }

        $courses = $query->latest()->get();

        $counts = [
            'all'               => Course::where('department_id', $department->id)->whereHas('courseSpecification', fn($q) => $q->where('status', '!=', 'draft'))->count(),
            'submitted'         => $this->countByStatus($department->id, 'under_review'),
            'approved'          => $this->countByStatus($department->id, 'approved'),
            'rejected'          => $this->countByStatus($department->id, 'rejected'),
            'revision_requested'=> $this->countByStatus($department->id, 'revision_requested'),
        ];

        return view('department-head.approvals.index', compact('courses', 'counts', 'status', 'department'));
    }

    public function show(Course $course)
    {
        $department = $this->getDepartment();
        abort_unless($course->department_id === $department->id, 403);

        $course->load(['courseSpecification', 'doctors', 'department']);
        abort_if(! $course->courseSpecification, 404, 'No specification exists for this course yet.');

        $spec = $course->courseSpecification;
        return view('department-head.approvals.show', compact('course', 'spec'));
    }

    public function review(ReviewCourseContentRequest $request, Course $course)
    {
        $department = $this->getDepartment();
        abort_unless($course->department_id === $department->id, 403);
        abort_if(! $course->courseSpecification, 404);

        $action  = $request->input('action');
        $comment = $request->input('rejection_comment');

        $spec = $course->courseSpecification;
        $status = match ($action) {
            'approve'          => 'approved',
            'reject'           => 'rejected',
            'request_revision' => 'rejected', // Or 'revision_requested' if we had it, but model has 'rejected'
        };

        $spec->update([
            'status' => $status,
            'rejection_reason' => $comment,
            'admin_comments' => $comment
        ]);

        $messages = [
            'approve'          => 'Course content approved successfully.',
            'reject'           => 'Course content rejected and feedback sent to the doctor.',
            'request_revision' => 'Revision requested and feedback sent to the doctor.',
        ];

        return back()->with('success', $messages[$action]);
    }

    private function countByStatus(int $deptId, string $status): int
    {
        return Course::where('department_id', $deptId)
            ->whereHas('courseSpecification', fn($q) => $q->where('status', $status))
            ->count();
    }
}
