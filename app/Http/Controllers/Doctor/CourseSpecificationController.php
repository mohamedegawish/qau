<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Concerns\HandlesCourseSpecificationForm;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseSpecification;
use Illuminate\Http\Request;

class CourseSpecificationController extends Controller
{
    use HandlesCourseSpecificationForm;

    public function index()
    {
        $user = auth()->user();
        $myCourses = $user->courses()
            ->with(['department.faculty', 'courseSpecification'])
            ->paginate(15);

        return view('doctor.specifications.index', compact('myCourses'));
    }

    public function show(Course $course)
    {
        if (! auth()->user()->courses->contains($course->id)) {
            abort(403, 'Unauthorized access to this course.');
        }

        $course->load('department.faculty.university', 'department.academicPrograms', 'department.head');

        $spec = $course->courseSpecification()->firstOrCreate(
            ['course_id' => $course->id],
            ['status' => CourseSpecification::STATUS_DRAFT]
        );

        $departmentPrograms = $course->department->academicPrograms()->with('programSpecification')->get();

        return view('doctor.specifications.show', compact('course', 'spec', 'departmentPrograms'));
    }

    public function update(Request $request, Course $course)
    {
        if (! auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        $spec = $course->courseSpecification;
        if (! $spec) {
            $spec = $course->courseSpecification()->create([
                'status' => CourseSpecification::STATUS_DRAFT,
            ]);
        }

        if (in_array($spec->status, [CourseSpecification::STATUS_UNDER_REVIEW, CourseSpecification::STATUS_APPROVED], true)) {
            return back()->with('error', 'Cannot edit specification while it is under review or approved.');
        }

        $this->saveCourseSpecificationDraft($course, $request->all());

        return back()->with('success', 'Course specification saved successfully as draft.');
    }

    public function submit(Course $course)
    {
        if (! auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        $spec = $course->courseSpecification;
        abort_if(! $spec, 422);

        $spec->update([
            'status'           => CourseSpecification::STATUS_UNDER_REVIEW,
            'submitted_at'     => now(),
            'rejection_reason' => null,
        ]);

        return redirect()->route('doctor.dashboard')->with('success', 'Course specification submitted for review successfully.');
    }

    public function preview(Course $course)
    {
        if (! auth()->user()->courses->contains($course->id)) {
            abort(403);
        }

        $spec = $course->courseSpecification;
        $course->load('department.faculty.university', 'department.head');

        return view('doctor.specifications.preview', compact('course', 'spec'));
    }
}
